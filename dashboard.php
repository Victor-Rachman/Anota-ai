<?php
ob_start();

include '_header.php';
$conn = conecta();

$mensagem_sucesso = '';
$mensagem_erro = '';

// Confirma ou cancela a reserva
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reserva_id = intval($_POST['id_compra'] ?? 0);
    $acao = strtoupper($_POST['acao'] ?? '');

    // Confirmar entrega
    if ($acao === 'CONFIRMAR') {
        try {
            // Atualiza o status para 'entregue' (valor válido no ENUM do PostgreSQL) e atualiza a data
            $stmt_status = $conn->prepare("
                UPDATE COMPRA
                SET status = 'entregue', data = CURRENT_TIMESTAMP
                WHERE id_compra = :id_compra AND status = 'reservado'
            ");

            if ($stmt_status->execute([':id_compra' => $reserva_id])) {
                $mensagem_sucesso = "Pedido #{$reserva_id} entregue com sucesso!";
            } else {
                throw new Exception("Não foi possível atualizar o status do pedido.");
            }
        } catch (Exception $e) {
            $mensagem_erro = 'Erro ao confirmar a entrega: ' . $e->getMessage();
        }
    }
    // Cancelar reserva
    else if ($acao === 'CANCELAR') {
        $stmt_cancela = $conn->prepare("
            UPDATE COMPRA
            SET status = 'cancelado', data = CURRENT_TIMESTAMP
            WHERE id_compra = :id_compra AND status = 'reservado'
        ");
        if ($stmt_cancela->execute([':id_compra' => $reserva_id])) {
            $mensagem_sucesso = "Reserva #{$reserva_id} cancelada com sucesso.";
        } else {
            $mensagem_erro = 'Erro ao cancelar a reserva.';
        }
    }

    $query_string = $_GET ? '?' . http_build_query($_GET) : '';
    header("Location: dashboard.php" . $query_string);
    exit();
}

$busca = trim($_GET['busca'] ?? '');
$filtro_status = $_GET['status'] ?? 'reservado';

$sql = "
    SELECT 
        c.id_compra,
        c.status,
        c.data,
        u.nome AS nome_usuario,
        u.telefone AS celular,
        u.email
    FROM COMPRA c
    LEFT JOIN USUARIO u ON c.fk_usuario = u.id_usuario
    WHERE c.status != 'carrinho'
";

$params = [];

if (!empty($filtro_status) && $filtro_status !== 'todos') {
    $sql .= " AND c.status = :filtro_status";
    $params[':filtro_status'] = $filtro_status;
}

if (!empty($busca)) {
    $sql .= " AND (
        CAST(c.id_compra AS TEXT) = :busca_exact 
        OR LOWER(u.nome) LIKE LOWER(:busca_like) 
        OR u.telefone LIKE :busca_like 
        OR LOWER(u.email) LIKE LOWER(:busca_like)
    )";
    $params[':busca_exact'] = $busca;
    $params[':busca_like'] = "%{$busca}%";
}

$sql .= " ORDER BY c.data DESC";

$stmt_compras = $conn->prepare($sql);
$stmt_compras->execute($params);
$compras = $stmt_compras->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/global.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/dashboard.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="icon" href="<?= $url_ini ?>img/logo-oficial.jpg" type="image/jpeg">

<main class="container-admin">
    <header class="titulo-secao">
        <h2>Confirmação de Retirada</h2>
        <p>Busque pelo celular ou número do pedido para confirmar a entrega do produto.</p>
    </header>

    <?php if (!empty($mensagem_sucesso)): ?>
        <div class="alert alert-sucesso"><?= $mensagem_sucesso ?></div>
    <?php endif; ?>

    <?php if (!empty($mensagem_erro)): ?>
        <div class="alert alert-erro"><?= $mensagem_erro ?></div>
    <?php endif; ?>

    <!-- BARRA DE FILTROS -->
    <form method="GET" class="painel-filtros">
        <input
            type="text"
            name="busca"
            class="campo-busca-admin"
            placeholder="Buscar por Celular, Nome ou #ID..."
            value="<?= htmlspecialchars($busca) ?>">

        <select name="status" class="select-status-admin">
            <option value="reservado" <?= $filtro_status == 'reservado' ? 'selected' : '' ?>>Reservados (Aguardando Retirada)</option>
            <option value="entregue" <?= $filtro_status == 'entregue' ? 'selected' : '' ?>>Entregues</option>
            <option value="cancelado" <?= $filtro_status == 'cancelado' ? 'selected' : '' ?>>Cancelados</option>
            <option value="todos" <?= $filtro_status == 'todos' ? 'selected' : '' ?>>Todos os Status</option>
        </select>

        <button type="submit" class="btn-filtrar-admin">Filtrar</button>
    </form>

    <!-- CARDS DE PEDIDOS -->
    <?php if ($compras && count($compras) > 0): ?>
        <?php foreach ($compras as $compra):
            $id_c = $compra['id_compra'];

            $stmt_detalhes = $conn->prepare("
                SELECT p.nome, p.valor_unitario, cp.quantidade, (p.valor_unitario * cp.quantidade) AS subtotal
                FROM COMPRA_PRODUTO cp
                JOIN PRODUTO p ON cp.fk_produto = p.id_produto
                WHERE cp.fk_compra = :id_compra
            ");
            $stmt_detalhes->execute([':id_compra' => $id_c]);
            $itens = $stmt_detalhes->fetchAll(PDO::FETCH_ASSOC);

            $subtotal_compra = 0;
            $qtd_total_itens = 0;
            foreach ($itens as $it) {
                $subtotal_compra += $it['subtotal'];
                $qtd_total_itens += $it['quantidade'];
            }
            $desconto = ($qtd_total_itens >= 2) ? 5.00 : 0.00;
            $total_compra = max(0, $subtotal_compra - $desconto);
        ?>
            <div class="card-pedido">
                <div class="pedido-topo">
                    <div>
                        <span class="pedido-id">Pedido #<?= $id_c ?></span>
                        <span class="pedido-data"><?= date('d/m/Y H:i', strtotime($compra['data'])) ?></span>
                    </div>
                    <span class="badge-status badge-<?= strtolower($compra['status']) ?>">
                        <?= ucfirst($compra['status']) ?>
                    </span>
                </div>

                <div class="pedido-cliente">
                    <strong>Cliente:</strong> <?= htmlspecialchars($compra['nome_usuario'] ?? 'Cliente Não Identificado') ?><br>
                    <strong>Celular:</strong> <?= htmlspecialchars($compra['celular'] ?? 'Não informado') ?> |
                    <strong>E-mail:</strong> <?= htmlspecialchars($compra['email'] ?? 'Não informado') ?>
                </div>

                <table class="tabela-itens">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Valor Unit.</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nome']) ?></td>
                                <td><?= $item['quantidade'] ?></td>
                                <td>R$ <?= number_format($item['valor_unitario'], 2, ',', '.') ?></td>
                                <td>R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="pedido-resumo-valores">
                    Subtotal: R$ <?= number_format($subtotal_compra, 2, ',', '.') ?><br>
                    <?php if ($desconto > 0): ?>
                        <span class="linha-desconto">Desconto (2+ itens): - R$ 5,00</span><br>
                    <?php endif; ?>
                    Total a Cobrar: <span class="valor-total">R$ <?= number_format($total_compra, 2, ',', '.') ?></span>
                </div>

                <?php if ($compra['status'] === 'reservado'): ?>
                    <div class="pedido-acoes">
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Confirmar a entrega do pedido #<?= $id_c ?>?');">
                            <input type="hidden" name="id_compra" value="<?= $id_c ?>">
                            <input type="hidden" name="acao" value="CONFIRMAR">
                            <button type="submit" class="btn-confirmar-entrega">
                                ✓ Confirmar Entrega
                            </button>
                        </form>

                        <form method="POST" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja cancelar esta reserva?');">
                            <input type="hidden" name="id_compra" value="<?= $id_c ?>">
                            <input type="hidden" name="acao" value="CANCELAR">
                            <button type="submit" class="btn-cancelar-pedido">
                                ✕ Cancelar Reserva
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="admin-vazio">
            <p>Nenhum pedido encontrado para o filtro selecionado.</p>
        </div>
    <?php endif; ?>
</main>

<?php include "_rodape.php"; ?>