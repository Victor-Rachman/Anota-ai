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

function ChecaEstoqueAdesivo($conn, $nomeAdesivo)
{
    // A opção "Sem Adesivo" não tem limite de estoque
    if ($nomeAdesivo === 'Sem Adesivo' || empty($nomeAdesivo)) {
        return 999999;
    }

    $sql = "
        SELECT 
            (
                COALESCE((
                    SELECT SUM(ea.quantidade) 
                    FROM ENTRADA_ADESIVO ea 
                    JOIN ADESIVO a ON ea.fk_adesivo = a.id_adesivo 
                    WHERE a.nome = :adesivo1
                ), 0) - 
                COALESCE((
                    SELECT SUM(cp.quantidade) 
                    FROM COMPRA_PRODUTO cp 
                    JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                    WHERE cp.adesivo = :adesivo2 AND c.status IN ('reservado', 'entregue')
                ), 0)
            ) AS estoque_disponivel
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([':adesivo1' => $nomeAdesivo, ':adesivo2' => $nomeAdesivo]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return (int)($row['estoque_disponivel'] ?? 0);
}

$id_compra = 0;
$status = "carrinho";
$id_usuario = null;

CriaCarrinho($conn, $id_compra, $status, $id_usuario);

$conectado = !empty($_SESSION['id']);

$operacao       = isset($_GET['operacao']) ? strtoupper($_GET['operacao']) : '';
$id_produto     = isset($_GET['id_produto']) ? intval($_GET['id_produto']) : 0;
$adesivo        = isset($_GET['adesivo']) ? trim($_GET['adesivo']) : 'Sem Adesivo';
$adesivo_novo   = isset($_GET['adesivo_novo']) ? trim($_GET['adesivo_novo']) : '';
$is_ajax        = isset($_GET['ajax']) && $_GET['ajax'] == '1';
$mensagem_reserva = "";

if ($id_compra > 0) {
    // Preenche valor_unitario caso esteja nulo
    $stmt_fix_precos = $conn->prepare("
        UPDATE COMPRA_PRODUTO cp 
        SET valor_unitario = p.valor_unitario 
        FROM PRODUTO p 
        WHERE cp.fk_produto = p.id_produto 
          AND cp.fk_compra = :fk_compra 
          AND cp.valor_unitario IS NULL
    ");
    $stmt_fix_precos->execute([':fk_compra' => $id_compra]);

    $quantidade_item = 0;
    $total_produto_no_carrinho = 0;

    if ($id_produto > 0) {
        $stmt_qtd = $conn->prepare("SELECT quantidade FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo");
        $stmt_qtd->execute([
            ':fk_compra'  => $id_compra,
            ':fk_produto' => $id_produto,
            ':adesivo'    => $adesivo
        ]);
        $row_qtd = $stmt_qtd->fetch(PDO::FETCH_ASSOC);
        if ($row_qtd) {
            $quantidade_item = (int)$row_qtd['quantidade'];
        }

        $stmt_tot = $conn->prepare("SELECT COALESCE(SUM(quantidade), 0) AS total FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto");
        $stmt_tot->execute([
            ':fk_compra'  => $id_compra,
            ':fk_produto' => $id_produto
        ]);
        $row_tot = $stmt_tot->fetch(PDO::FETCH_ASSOC);
        if ($row_tot) {
            $total_produto_no_carrinho = (int)$row_tot['total'];
        }
    }

    // ALTERAR ADESIVO DIRETAMENTE NO CARRINHO
    if ($operacao == 'ALTERAR_ADESIVO' && $id_produto > 0 && !empty($adesivo_novo) && $adesivo !== $adesivo_novo) {

        // Valida estoque do novo adesivo
        if ($adesivo_novo !== 'Sem Adesivo') {
            $estoque_novo_adesivo = ChecaEstoqueAdesivo($conn, $adesivo_novo);

            $stmt_qtd_novo = $conn->prepare("SELECT COALESCE(SUM(quantidade), 0) AS total FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND adesivo = :adesivo AND fk_produto != :id_produto");
            $stmt_qtd_novo->execute([':fk_compra' => $id_compra, ':adesivo' => $adesivo_novo, ':id_produto' => $id_produto]);
            $outros_no_carrinho = (int)($stmt_qtd_novo->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);

            if (($outros_no_carrinho + $quantidade_item) > $estoque_novo_adesivo) {
                header("Location: carrinho.php?erro=sem_estoque_adesivo");
                exit;
            }
        }

        // Verifica se o novo adesivo já existe no carrinho para o mesmo produto
        $stmt_chk = $conn->prepare("SELECT quantidade FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo_novo");
        $stmt_chk->execute([
            ':fk_compra'     => $id_compra,
            ':fk_produto'    => $id_produto,
            ':adesivo_novo'  => $adesivo_novo
        ]);
        $row_chk = $stmt_chk->fetch(PDO::FETCH_ASSOC);

        if ($row_chk) {
            // Se já existe, soma a quantidade ao adesivo novo e remove a linha antiga
            $stmt_merge = $conn->prepare("UPDATE COMPRA_PRODUTO SET quantidade = quantidade + :qtd WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo_novo");
            $stmt_merge->execute([
                ':qtd'          => $quantidade_item,
                ':fk_compra'    => $id_compra,
                ':fk_produto'   => $id_produto,
                ':adesivo_novo' => $adesivo_novo
            ]);

            $stmt_del_old = $conn->prepare("DELETE FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo_antigo");
            $stmt_del_old->execute([
                ':fk_compra'     => $id_compra,
                ':fk_produto'    => $id_produto,
                ':adesivo_antigo' => $adesivo
            ]);
        } else {
            // Se não existe, apenas atualiza o nome do adesivo
            $stmt_upd_ad = $conn->prepare("UPDATE COMPRA_PRODUTO SET adesivo = :adesivo_novo WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo_antigo");
            $stmt_upd_ad->execute([
                ':adesivo_novo'  => $adesivo_novo,
                ':fk_compra'     => $id_compra,
                ':fk_produto'    => $id_produto,
                ':adesivo_antigo' => $adesivo
            ]);
        }

        header("Location: carrinho.php");
        exit;
    }

    // INCLUIR PRODUTO NO CARRINHO
    else if ($operacao == 'INCLUIR' && $id_produto > 0) {

        // 1. Valida estoque físico da caderneta
        $stmt_est = $conn->prepare("
            SELECT 
                (
                    COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = :id1), 0) - 
                    COALESCE((
                        SELECT SUM(cp.quantidade) 
                        FROM COMPRA_PRODUTO cp 
                        JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                        WHERE cp.fk_produto = :id2 AND c.status IN ('reservado', 'entregue')
                    ), 0)
                ) AS estoque_atual
        ");
        $stmt_est->execute([':id1' => $id_produto, ':id2' => $id_produto]);
        $row_est = $stmt_est->fetch(PDO::FETCH_ASSOC);
        $estoque_produto = (int)($row_est['estoque_atual'] ?? 0);

        if (($total_produto_no_carrinho + 1) > $estoque_produto) {
            if ($is_ajax) {
                ob_clean();
                echo "sem_estoque";
                exit;
            }
            header("Location: carrinho.php?erro=sem_estoque");
            exit;
        }

        // 2. Valida estoque do adesivo escolhido
        if ($adesivo !== 'Sem Adesivo') {
            $estoque_adesivo = ChecaEstoqueAdesivo($conn, $adesivo);

            $stmt_qtd_ad = $conn->prepare("SELECT COALESCE(SUM(quantidade), 0) AS total FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND adesivo = :adesivo");
            $stmt_qtd_ad->execute([':fk_compra' => $id_compra, ':adesivo' => $adesivo]);
            $qtd_adesivo_no_carrinho = (int)($stmt_qtd_ad->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);

            if (($qtd_adesivo_no_carrinho + 1) > $estoque_adesivo) {
                if ($is_ajax) {
                    ob_clean();
                    echo "sem_estoque_adesivo";
                    exit;
                }
                header("Location: carrinho.php?erro=sem_estoque_adesivo");
                exit;
            }
        }

        if ($quantidade_item == 0) {
            $stmt_inc = $conn->prepare("
                INSERT INTO COMPRA_PRODUTO (quantidade, fk_compra, fk_produto, valor_unitario, adesivo) 
                SELECT 1, :fk_compra, :fk_produto, valor_unitario, :adesivo 
                FROM PRODUTO 
                WHERE id_produto = :fk_produto
            ");
            $stmt_inc->execute([
                ':fk_compra'  => $id_compra,
                ':fk_produto' => $id_produto,
                ':adesivo'    => $adesivo
            ]);
        } else {
            $stmt_upd = $conn->prepare("
                UPDATE COMPRA_PRODUTO 
                SET quantidade = quantidade + 1,
                    valor_unitario = COALESCE(valor_unitario, (SELECT valor_unitario FROM PRODUTO WHERE id_produto = :fk_produto))
                WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo
            ");
            $stmt_upd->execute([
                ':fk_compra'  => $id_compra,
                ':fk_produto' => $id_produto,
                ':adesivo'    => $adesivo
            ]);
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
        if ($quantidade_item > 1) {
            $stmt_dec = $conn->prepare("UPDATE COMPRA_PRODUTO SET quantidade = quantidade - 1 WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo");
            $stmt_dec->execute([
                ':fk_compra'  => $id_compra,
                ':fk_produto' => $id_produto,
                ':adesivo'    => $adesivo
            ]);
        } else if ($quantidade_item == 1) {
            $stmt_del = $conn->prepare("DELETE FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo");
            $stmt_del->execute([
                ':fk_compra'  => $id_compra,
                ':fk_produto' => $id_produto,
                ':adesivo'    => $adesivo
            ]);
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
        if ($quantidade_item >= 1) {
            $stmt_del = $conn->prepare("DELETE FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra AND fk_produto = :fk_produto AND adesivo = :adesivo");
            $stmt_del->execute([
                ':fk_compra'  => $id_compra,
                ':fk_produto' => $id_produto,
                ':adesivo'    => $adesivo
            ]);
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

            $stmt_count = $conn->prepare("SELECT SUM(quantidade) AS total_qtd FROM COMPRA_PRODUTO WHERE fk_compra = :fk_compra");
            $stmt_count->execute([':fk_compra' => $id_compra]);
            $res_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
            $total_qtd = (int)($res_count['total_qtd'] ?? 0);

            $acrescimo_desconto = ($total_qtd >= 2) ? -5.00 : 0.00;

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
            $mensagem_reserva = "Sua compra foi reservada com sucesso! Vá até a loja na sala 7 do Colégio Técnico Industrial (CTI) e informe o seu celular cadastrado para retirar seus produtos.";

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
                        <p style='margin: 5px 0 0 0;'>Vá até a loja na sala 7 do Colégio Técnico Industrial (CTI) e informe o seu celular cadastrado para retirar seus produtos.</p>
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

// Lista os produtos do carrinho
$subtotal_bruto = 0;
$qtd_itens = 0;
$itens = [];

if ($id_compra > 0) {
    $sql_grid = "
        SELECT 
            p.id_produto, 
            p.descricao, 
            p.nome, 
            p.valor_unitario, 
            p.imagem, 
            cp.quantidade, 
            COALESCE(cp.adesivo, 'Sem Adesivo') AS adesivo,
            (p.valor_unitario * cp.quantidade) AS subtotal,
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
        WHERE cp.fk_compra = :fk_compra
        ORDER BY p.id_produto ASC, cp.adesivo ASC
    ";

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

// Opções de adesivos disponíveis no sistema
$opcoes_adesivo = ['Sem Adesivo', 'Informática', 'Mecânica', 'Eletrônica'];

// Cálculo do Desconto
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

    <?php if (isset($_GET['erro']) && $_GET['erro'] == 'sem_estoque'): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            Atenção: A quantidade solicitada excede o estoque disponível da caderneta!
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['erro']) && $_GET['erro'] == 'sem_estoque_adesivo'): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            Atenção: O adesivo selecionado não possui unidades suficientes em estoque!
        </div>
    <?php endif; ?>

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
                    $sub           = $item['subtotal'];
                    $nome_exibicao = $item['nome'];
                    $img_path      = !empty($item['imagem']) ? $item['imagem'] : "img/produtos/preto.webp";
                    $est_disp      = (int)$item['estoque_disponivel'];
                    $adesivo_atual = $item['adesivo'];
                    $adesivo_enc   = urlencode($adesivo_atual);
            ?>
                    <div class="item-carrinho">
                        <div class="item-imagem">
                            <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($nome_exibicao) ?>">
                        </div>

                        <div class="item-detalhes">
                            <h3><?= htmlspecialchars($nome_exibicao) ?></h3>

                            <?php if ($status == 'carrinho'): ?>
                                <div class="seletor-adesivo-carrinho">
                                    <label>Adesivo:</label>
                                    <select class="select-adesivo" data-id-produto="<?= $item['id_produto'] ?>" data-adesivo-atual="<?= htmlspecialchars($adesivo_atual) ?>">
                                        <?php foreach ($opcoes_adesivo as $op): ?>
                                            <option value="<?= $op ?>" <?= $op === $adesivo_atual ? 'selected' : '' ?>>
                                                <?= $op ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php else: ?>
                                <span class="item-adesivo">
                                    Adesivo: <?= htmlspecialchars($adesivo_atual) ?>
                                </span>
                            <?php endif; ?>

                            <div class="preco-unitario">
                                R$<?= number_format($item['valor_unitario'], 2, ',', '.') ?>
                                <span class="info-estoque">
                                    Disponível em estoque: <strong><?= $est_disp ?></strong>
                                </span>
                            </div>
                        </div>

                        <div class="item-acoes">
                            <?php if ($status == 'carrinho'): ?>
                                <div class="controle-qtd">
                                    <a href="carrinho.php?operacao=DESCRECE&id_produto=<?= $item['id_produto'] ?>&adesivo=<?= $adesivo_enc ?>" class="btn-qtd" style="text-decoration:none;">-</a>
                                    <input type="text" class="input-qtd" value="<?= $item['quantidade'] ?>" readonly>
                                    <a href="carrinho.php?operacao=INCLUIR&id_produto=<?= $item['id_produto'] ?>&adesivo=<?= $adesivo_enc ?>" class="btn-qtd" style="text-decoration:none;">+</a>
                                </div>
                                <a href="carrinho.php?operacao=EXCLUIR&id_produto=<?= $item['id_produto'] ?>&adesivo=<?= $adesivo_enc ?>" class="btn-remover" title="Remover item">
                                    ✕
                                </a>
                            <?php else: ?>
                                <span>Qtd: <?= $item['quantidade'] ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="item-subtotal">
                            <span class="label-subtotal">Subtotal</span>
                            <span class="valor-subtotal">R$<?= number_format($sub, 2, ',', '.') ?></span>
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
                <span>R$<?= number_format($subtotal_bruto, 2, ',', '.') ?></span>
            </div>

            <?php if ($desconto > 0): ?>
                <div class="linha-resumo linha-desconto">
                    <span>Desconto (2+ itens)</span>
                    <span>R$<?= number_format($desconto, 2, ',', '.') ?></span>
                </div>
                <p class="mensagem-cupom sucesso">
                    ✓ Cupom aplicado:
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
                <span>R$<?= number_format($total_final, 2, ',', '.') ?></span>
            </div>

            <hr class="divisor-resumo">

            <!-- AVISO DE TEMPO DE RESERVA DESTACADO -->
            <div class="alerta-tempo-reserva" style="background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 10px 12px; border-radius: 6px; font-size: 0.85rem; text-align: center; font-weight: 600; margin-bottom: 12px;">
                ⚠️ A reserva é válida apenas até as 00h!
            </div>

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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selects = document.querySelectorAll(".select-adesivo");
        selects.forEach(select => {
            select.addEventListener("change", function() {
                const idProduto = this.dataset.idProduto;
                const adesivoAtual = encodeURIComponent(this.dataset.adesivoAtual);
                const adesivoNovo = encodeURIComponent(this.value);

                window.location.href = `carrinho.php?operacao=ALTERAR_ADESIVO&id_produto=${idProduto}&adesivo=${adesivoAtual}&adesivo_novo=${adesivoNovo}`;
            });
        });
    });
</script>

<?php include "_rodape.php"; ?>