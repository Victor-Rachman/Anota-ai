<?php
include "_header.php";

$conn = conecta();

// Busca todos os dados dos produtos e calcula o estoque atual
$select = $conn->query("
    SELECT 
        p.*, 
        (
            COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = p.id_produto), 0) - 
            COALESCE((
                SELECT SUM(cp.quantidade) 
                FROM COMPRA_PRODUTO cp 
                JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                WHERE cp.fk_produto = p.id_produto AND c.status IN ('reservado', 'entregue')
            ), 0)
        ) AS estoque
    FROM PRODUTO p 
    WHERE p.id_produto IN (28, 29, 33)
");

$produtos = $select->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/produtos.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<script src="<?= $url_ini ?>js/global.js" defer></script>
<script src="<?= $url_ini ?>js/produtos.js" defer></script>

<main class="pagina-produtos">

    <section class="cabecalho-produtos">
        <div class="titulo-produtos">
            <h1>Nossos Produtos</h1>
            <p>Encontre a caderneta perfeita para acompanhar seus estudos e sua rotina.</p>
        </div>

        <select id="ordenarProdutos">
            <option value="padrao">Ordenar por</option>
            <option value="menor-preco">Menor preço</option>
            <option value="maior-preco">Maior preço</option>
            <option value="nome">Nome</option>
        </select>
    </section>

    <section class="lista-produtos" aria-label="Produtos">

        <?php foreach ($produtos as $p): ?>
            <?php 
                $id            = $p['id_produto'];
                $nome          = $p['nome'] ?? $p['nome_produto'] ?? 'Produto';
                $descricao     = $p['descricao'] ?? '';
                $imagem        = $p['imagem'] ?? 'padrao.webp';
                $slug          = $p['slug'] ?? strtolower(str_replace(' ', '-', $nome));
                $preco         = $p['valor_unitario'];
                $estoque_atual = $p['estoque'];
                $esgotado      = $estoque_atual <= 0;
            ?>
            <article class="card-produto" data-id="<?= $id ?>" data-produto="<?= $slug ?>" data-nome="<?= htmlspecialchars($nome) ?>" data-preco="<?= number_format($preco, 2, '.', '') ?>">
                <div class="imagem-produto">
                    <?php if ($esgotado): ?>
                        <span class="badge-esgotado">Esgotado</span>
                    <?php else: ?>
                        <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                    <?php endif; ?>

                    <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">❮</button>
                    <img src="<?= $url_ini ?><?= $imagem ?>" alt="<?= htmlspecialchars($nome) ?>">
                    <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">❯</button>
                </div>

                <div class="informacoes-produto">
                    <h2><?= htmlspecialchars($nome) ?></h2>
                    <p><?= htmlspecialchars($descricao) ?></p>

                    <div class="rodape-produto">
                        <strong>R$ <?= number_format($preco, 2, ',', '.') ?></strong>
                        <div class="acoes-produto">
                            <?php if ($esgotado): ?>
                                <button class="btn-comprar esgotado" disabled>Indisponível</button>
                                <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                            <?php else: ?>
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>" class="btn-comprar">COMPRAR</a>
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

    </section>

</main>

<?php include "_rodape.php"; ?>