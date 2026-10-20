<?php

ob_start();

// Define o fuso horário oficial para o Brasil (Brasília)
date_default_timezone_set('America/Sao_Paulo');

include "_header.php";
$conn = conecta();

function CriaCarrinho($conn, &$pIdCompra, &$pStatusCompra, &$pIdUsuario = null)
{
    $session_id = session_id();

    $pIdCompra = 0;
    $pStatusCompra = "carrinho";
    $pIdUsuario = isset($_SESSION['id']) ? (int)$_SESSION['id'] : null;

    if ($pIdUsuario !== null) {
        $stmt = $conn->prepare("SELECT id_compra, status FROM COMPRA WHERE fk_usuario = :fk_usuario AND status = 'carrinho' LIMIT 1");
        $stmt->execute([':fk_usuario' => $pIdUsuario]);
        $row_compra = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row_compra) {
            $pIdCompra = $row_compra['id_compra'];
            $pStatusCompra = $row_compra['status'];
        }
    }

    if ($pIdCompra == 0 && !empty($session_id)) {
        $stmt_sess = $conn->prepare("SELECT id_compra, status FROM COMPRA WHERE sessao = :sessao AND status = 'carrinho' LIMIT 1");
        $stmt_sess->execute([':sessao' => $session_id]);
        $row_sess = $stmt_sess->fetch(PDO::FETCH_ASSOC);

        if ($row_sess) {
            $pIdCompra = $row_sess['id_compra'];
            $pStatusCompra = $row_sess['status'];

            if ($pIdUsuario !== null) {
                $stmt_upd = $conn->prepare("UPDATE COMPRA SET fk_usuario = :fk_usuario WHERE id_compra = :id_compra");
                $stmt_upd->execute([':fk_usuario' => $pIdUsuario, ':id_compra' => $pIdCompra]);
            }
        }
    }

    if ($pIdCompra == 0) {
        $hoje = date('Y-m-d H:i:s');

        if ($pIdUsuario !== null) {
            $stmt_ins = $conn->prepare("INSERT INTO COMPRA (status, data, sessao, fk_usuario) VALUES (:status, :hoje, :sessao, :fk_usuario) RETURNING id_compra");
            $stmt_ins->execute([
                ':status'     => $pStatusCompra,
                ':hoje'       => $hoje,
                ':sessao'     => $session_id,
                ':fk_usuario' => $pIdUsuario
            ]);
        } else {
            $stmt_ins = $conn->prepare("INSERT INTO COMPRA (status, data, sessao) VALUES (:status, :hoje, :sessao) RETURNING id_compra");
            $stmt_ins->execute([
                ':status' => $pStatusCompra,
                ':hoje'   => $hoje,
                ':sessao' => $session_id
            ]);
        }

        $row_new = $stmt_ins->fetch(PDO::FETCH_ASSOC);
        if ($row_new && isset($row_new['id_compra'])) {
            $pIdCompra = $row_new['id_compra'];
        }
    }
}

$id_compra = 0;
$status = "carrinho";
$id_usuario = null;

CriaCarrinho($conn, $id_compra, $status, $id_usuario);

$conectado = !empty($_SESSION['id']);

$operacao = isset($_GET['operacao']) ? strtoupper($_GET['operacao']) : '';
$id_produto = isset($_GET['id_produto']) ? intval($_GET['id_produto']) : 0;
$is_ajax = isset($_GET['ajax']) && $_GET['ajax'] == '1';
$mensagem_reserva = "";

if ($id_compra > 0) {
    // Garante que qualquer produto nesta compra sem valor_unitario seja preenchido
    $stmt_fix_precos = $conn->prepare("
        UPDATE COMPRA_PRODUTO cp 
        SET valor_unitario = p.valor_unitario 
        FROM PRODUTO p 
        WHERE cp.fk_produto = p.id_produto 
          AND cp.fk_compra = :fk_compra 
          AND cp.valor_unitario IS NULL
    ");
    $stmt_fix_precos->execute([':fk_compra' => $id_compra]);

    $quantidade = 0;
    if ($id_produto > 0) {
        $stmt_qtd = $conn->prepare("SELECT quantidade FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto");
        $stmt_qtd->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
        $row_qtd = $stmt_qtd->fetch(PDO::FETCH_ASSOC);
        if ($row_qtd) {
            $quantidade = (int)$row_qtd['quantidade'];
        }
    }

    // INCLUIR PRODUTO NO CARRINHO (Com verificação de estoque)
    if ($operacao == 'INCLUIR' && $id_produto > 0) {

        // Consulta o estoque disponível do produto
        $stmt_est = $conn->prepare("
            SELECT (
                COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = :fk_produto), 0) - 
                COALESCE((
                    SELECT SUM(cp.quantidade) 
                    FROM COMPRA_PRODUTO cp 
                    JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                    WHERE cp.fk_produto = :fk_produto AND c.status IN ('reservado', 'entregue')
                ), 0)
            ) AS estoque
        ");
        $stmt_est->execute([':fk_produto' => $id_produto]);
        $estoque_disponivel = (int)($stmt_est->fetchColumn() ?? 0);

        // Só adiciona se o estoque suportar mais uma unidade
        if ($estoque_disponivel > $quantidade) {
            if ($quantidade == 0) {
                $stmt_inc = $conn->prepare("
                    INSERT INTO COMPRA_PRODUTO (quantidade, fk_compra, fk_produto, valor_unitario) 
                    SELECT 1, :fk_compra, :fk_produto, valor_unitario 
                    FROM PRODUTO 
                    WHERE id_produto = :fk_produto
                ");
                $stmt_inc->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
            } else {
                $stmt_upd = $conn->prepare("
                    UPDATE COMPRA_PRODUTO 
                    SET quantidade = quantidade + 1,
                        valor_unitario = COALESCE(valor_unitario, (SELECT valor_unitario FROM PRODUTO WHERE id_produto = :fk_produto))
                    WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto
                ");
                $stmt_upd->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
            }
        }

        if ($is_ajax) {
            ob_clean();
            echo "sucesso";
            exit;
        }
        header("Location: carrinho.php");
        exit;
    }

    // DECREMENTAR PRODUTO DO CARRINHO
    else if ($operacao == 'DESCRECE' && $id_produto > 0) {
        if ($quantidade > 1) {
            $stmt_dec = $conn->prepare("UPDATE COMPRA_PRODUTO SET quantidade = quantidade - 1 WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto");
            $stmt_dec->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
        } else if ($quantidade == 1) {
            $stmt_del = $conn->prepare("DELETE FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto");
            $stmt_del->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
        }

        if ($is_ajax) {
            ob_clean();
            echo "sucesso";
            exit;
        }
        header("Location: carrinho.php");
        exit;
    }

    // EXCLUIR PRODUTO DO CARRINHO
    else if ($operacao == 'EXCLUIR' && $id_produto > 0) {
        if ($quantidade >= 1) {
            $stmt_del = $conn->prepare("DELETE FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto");
            $stmt_del->execute([':fk_compra' => $id_compra, ':fk_produto' => $id_produto]);
        }

        if ($is_ajax) {
            ob_clean();
            echo "sucesso";
            exit;
        }
        header("Location: carrinho.php");
        exit;
    }

    // CANCELAR COMPRA 
    else if ($operacao == 'CANCELAR') {
        $hoje = date('Y-m-d H:i:s');
        $stmt_canc = $conn->prepare("UPDATE COMPRA SET status = 'cancelado', data = :hoje WHERE id_compra = :id_compra");
        $stmt_canc->execute([':hoje' => $hoje, ':id_compra' => $id_compra]);

        if ($is_ajax) {
            ob_clean();
            echo "sucesso";
            exit;
        }
        header("Location: carrinho.php");
        exit;
    }

    // FINALIZAR COMPRA
    else if ($operacao == 'FECHAR') {
        if ($conectado && $status == 'carrinho') {
            $hoje = date('Y-m-d H:i:s');

            // Recalcula o total de itens para validar o desconto de R$ 5,00
            $stmt_count = $conn->prepare("SELECT SUM(quantidade) AS total_qtd FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra");
            $stmt_count->execute([':fk_compra' => $id_compra]);
            $res_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
            $total_qtd = (int)($res_count['total_qtd'] ?? 0);

            // Se tiver 2 ou mais itens, aplica o desconto de R$ 5,00 (-5.00 no acréscimo)
            $acrescimo_desconto = ($total_qtd >= 2) ? -5.00 : 0.00;

            // Atualiza o status, data e grava o desconto em acrescimo_total
            if ($id_usuario !== null) {
                $stmt_fechar = $conn->prepare("
                    UPDATE COMPRA 
                    SET status = 'reservado', 
                        data = :hoje, 
                        fk_usuario = :fk_usuario, 
                        acrescimo_total = :acrescimo 
                    WHERE id_compra = :id_compra
                ");
                $stmt_fechar->execute([
                    ':hoje'       => $hoje,
                    ':fk_usuario' => $id_usuario,
                    ':acrescimo'  => $acrescimo_desconto,
                    ':id_compra'  => $id_compra
                ]);
            } else {
                $stmt_fechar = $conn->prepare("
                    UPDATE COMPRA 
                    SET status = 'reservado', 
                        data = :hoje, 
                        acrescimo_total = :acrescimo 
                    WHERE id_compra = :id_compra
                ");
                $stmt_fechar->execute([
                    ':hoje'      => $hoje,
                    ':acrescimo' => $acrescimo_desconto,
                    ':id_compra' => $id_compra
                ]);
            }

            $status = "reservado";
            $mensagem_reserva = "Sua compra foi reservada com sucesso! Vá até a loja na sala do evento e informe o seu celular cadastrado para retirar seus produtos.";

            $email = $_SESSION['email'] ?? $_SESSION['sessaoLogin'] ?? '';
            $nome  = $_SESSION['nome'] ?? 'Cliente';

            if (!empty($email)) {
                $titulo = "Reserva Confirmada - Pedido #" . $id_compra . " - Anota aí";

                $corpoEmail = "
                <div style='font-family: Arial, sans-serif; color: #333;'>
                    <h2 style='color: #28a745;'>Sua compra foi reservada com sucesso!</h2>
                    <p>Olá, <strong>" . htmlspecialchars($nome) . "</strong>!</p>
                    <p>Seu pedido <strong>#" . $id_compra . "</strong> foi reservado no sistema.</p>
                    
                    <div style='background-color: #f8f9fa; padding: 12px; border-left: 4px solid #28a745; margin: 15px 0;'>
                        <p style='margin: 0;'><strong>Instruções para retirada:</strong></p>
                        <p style='margin: 5px 0 0 0;'>Vá até a loja na sala do evento e informe o seu celular cadastrado para retirar seus produtos.</p>
                    </div>

                    <p>Obrigado por comprar na Anota aí!</p>
                </div>
            ";

                try {
                    EnviaEmail($titulo, $corpoEmail, $email);
                } catch (Exception $e) {
                    error_log("Erro ao enviar e-mail: " . $e->getMessage());
                }
            }

            if ($is_ajax) {
                ob_clean();
                echo "sucesso";
                exit;
            }
        }
    }
}

// Busca itens trazendo também a quantidade em estoque disponível
$subtotal_bruto = 0;
$qtd_itens = 0;
$itens = [];

if ($id_compra > 0) {
    $sql_grid = "SELECT p.id_produto, p.descricao, p.nome, p.valor_unitario, p.imagem, cp.quantidade, (p.valor_unitario * cp.quantidade) AS subtotal,
                 (
                     COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = p.id_produto), 0) - 
                     COALESCE((
                         SELECT SUM(cp2.quantidade) 
                         FROM COMPRA_PRODUTO cp2 
                         JOIN COMPRA c2 ON cp2.fk_compra = c2.id_compra 
                         WHERE cp2.fk_produto = p.id_produto AND c2.status IN ('reservado', 'entregue')
                     ), 0)
                 ) AS estoque_disponivel
                 FROM COMPRA_PRODUTO cp
                 INNER JOIN PRODUTO p ON cp.fk_produto = p.id_produto
                 WHERE cp.fk_compra = :fk_compra";

    $stmt_grid = $conn->prepare($sql_grid);
    $stmt_grid->execute([':fk_compra' => $id_compra]);
    $itens = $stmt_grid->fetchAll(PDO::FETCH_ASSOC);

    if ($itens && count($itens) > 0) {
        foreach ($itens as $item) {
            $subtotal_bruto += $item['subtotal'];
            $qtd_itens += $item['quantidade'];
        }
    }
}

// Cálculo da Regra de Desconto
$desconto = ($qtd_itens >= 2) ? 5.00 : 0.00;
$total_final = max(0, $subtotal_bruto - $desconto);
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/global.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/carrinho.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="icon" href="<?= $url_ini ?>img/logo-oficial.jpg" type="image/jpeg">

<main class="container-carrinho">
    <header class="titulo-secao">
        <h1>Meu Carrinho</h1>
        <p>Confira seus itens antes de finalizar a compra.</p>
    </header>

    <?php if (!empty($mensagem_reserva)): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            <?= $mensagem_reserva ?>
        </div>
    <?php endif; ?>

    <div class="carrinho-grid">

        <section class="carrinho-itens" aria-label="Itens do carrinho">
            <?php
            if ($itens && count($itens) > 0) {
                foreach ($itens as $item) {
                    $sub = $item['subtotal'];
                    $nome_exibicao = $item['nome'];
                    $img_path = !empty($item['imagem']) ? $item['imagem'] : "img/produto-padrao.jpg";
                    $estoque_disponivel = (int)($item['estoque_disponivel'] ?? 0);
                    $atingiu_limite_estoque = ($item['quantidade'] >= $estoque_disponivel);
            ?>
                    <div class="item-carrinho">
                        <div class="item-imagem">
                            <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($nome_exibicao) ?>">
                        </div>

                        <div class="item-detalhes">
                            <h3><?= htmlspecialchars($nome_exibicao) ?></h3>
                            <div class="preco-unitario">R$ <?= number_format($item['valor_unitario'], 2, ',', '.') ?></div>
                        </div>

                        <div class="item-acoes">
                            <?php if ($status == 'carrinho'): ?>
                                <div class="controle-qtd">
                                    <a href="carrinho.php?operacao=DESCRECE&id_produto=<?= $item['id_produto'] ?>" class="btn-qtd" style="text-decoration:none;">-</a>
                                    <input type="text" class="input-qtd" value="<?= $item['quantidade'] ?>" readonly>
                                    
                                    <?php if ($atingiu_limite_estoque): ?>
                                        <span class="btn-qtd" style="opacity: 0.4; cursor: not-allowed; text-decoration:none;" title="Estoque máximo atingido">+</span>
                                    <?php else: ?>
                                        <a href="carrinho.php?operacao=INCLUIR&id_produto=<?= $item['id_produto'] ?>" class="btn-qtd" style="text-decoration:none;">+</a>
                                    <?php endif; ?>
                                </div>
                                <a href="carrinho.php?operacao=EXCLUIR&id_produto=<?= $item['id_produto'] ?>" class="btn-remover" title="Remover item">
                                    ✕
                                </a>
                            <?php else: ?>
                                <span>Qtd: <?= $item['quantidade'] ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="item-subtotal">
                            <span class="label-subtotal">Subtotal</span>
                            <span class="valor-subtotal">R$ <?= number_format($sub, 2, ',', '.') ?></span>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <div id="carrinho-vazio" class="carrinho-vazio">
                    <p>Seu carrinho está vazio.</p>
                    <a href="<?= $url_ini ?>produtos.php" class="btn-voltar">
                        Ver produtos
                    </a>
                </div>
            <?php } ?>

        </section>

        <aside class="resumo-compra">

            <h2>Resumo do Pedido</h2>

            <div class="linha-resumo">
                <span>Subtotal (<?= $qtd_itens ?> <?= $qtd_itens == 1 ? 'item' : 'itens' ?>)</span>
                <span>R$ <?= number_format($subtotal_bruto, 2, ',', '.') ?></span>
            </div>

            <?php if ($desconto > 0): ?>
                <div class="linha-resumo linha-desconto">
                    <span>Desconto (2+ itens)</span>
                    <span>R$ <?= number_format($desconto, 2, ',', '.') ?></span>
                </div>
                <p class="mensagem-cupom sucesso">
                    ✓ Cupom applied:
                    <span class="codigo-cupom">CUPOM-ANOTAAI &mdash; R$ 5,00 OFF!</span>
                </p>
            <?php else: ?>
                <p class="mensagem-cupom">
                    Adicione 2 ou mais itens para ganhar R$ 5,00 de desconto!
                </p>
            <?php endif; ?>

            <hr class="divisor-resumo">

            <div class="linha-resumo total">
                <span>Total</span>
                <span>R$ <?= number_format($total_final, 2, ',', '.') ?></span>
            </div>

            <hr class="divisor-resumo">

            <div class="informacoes-adicionais">
                <p>Após a reserva, você receberá um e-mail de confirmação com as instruções para concluir a compra.</p>
                <p>A reserva é válida até 00h. Após esse período, a compra será cancelada automaticamente.</p>
                <p>Escolha seu adeviso na hora da compra!</p>
            </div>
            <hr class="divisor-resumo">

            <?php if ($conectado && $qtd_itens > 0 && $status == "carrinho"): ?>
                <a href="carrinho.php?operacao=FECHAR" class="btn-finalizar" style="display:block; text-align:center; text-decoration:none;">
                    Fechar e Reservar Compra
                </a>
            <?php elseif (!$conectado && $qtd_itens > 0 && $status == "carrinho"): ?>
                <a href="login.php" class="btn-finalizar" style="display:block; text-align:center; text-decoration:none; background-color: #6c757d;">
                    Faça Login para Reservar
                </a>
            <?php endif; ?>

            <?php if ($status == "carrinho" && $qtd_itens > 0): ?>
                <a href="carrinho.php?operacao=CANCELAR" style="display:block; text-align:center; color: #d9534f; margin-top: 10px; font-size: 0.85rem; text-decoration: none;">
                    Cancelar Carrinho
                </a>
            <?php endif; ?>

            <a href="<?= $url_ini ?>produtos.php" class="link-continuar" style="margin-top: 15px;">
                Continuar comprando
            </a>

        </aside>

    </div>
</main>

<?php include "_rodape.php"; ?>