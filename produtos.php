<?php
include "_header.php";

$conn = conecta();

// Busca o produto, o preço e calcula o estoque atual dos produtos (28, 29, 33)
$select = $conn->query("
    SELECT 
        p.id_produto, 
        p.valor_unitario,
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

// Organiza os dados em um array indexado pelo id_produto
$produtos = [];
while ($row = $select->fetch(PDO::FETCH_ASSOC)) {
    $produtos[$row['id_produto']] = $row;
}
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

        <!-- CARD 1: CADERNETA Bege (ID 29) -->
        <?php 
            $p29 = $produtos[29] ?? ['valor_unitario' => 0, 'estoque' => 0];
            $estoque_atual = $p29['estoque'];
            $esgotado = $estoque_atual <= 0;
        ?>
        <article class="card-produto" data-produto="caderneta-preto" data-nome="Caderneta Preto" data-preco="<?= number_format($p29['valor_unitario'], 2, '.', '') ?>">
            <div class="imagem-produto">
                <?php if ($esgotado): ?>
                    <span class="badge-esgotado">Esgotado</span>
                <?php else: ?>
                    <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                <?php endif; ?>

                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/bege.webp" alt="Caderneta Preto">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Bege</h2>
                <p>Caderneta de anotações com capa dura preta elegante e papel de alta gramatura.</p>

                <div class="rodape-produto">
                    <strong>R$ <?= number_format($p29['valor_unitario'], 2, ',', '.') ?></strong>
                    <div class="acoes-produto">
                        <?php if ($esgotado): ?>
                            <button class="btn-comprar esgotado" disabled>Indisponível</button>
                            <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                        <?php else: ?>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=29" class="btn-comprar">COMPRAR</a>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=29" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>


        <!-- CARD 2: CADERNETA Preto (ID 28) -->
        <?php 
            $p28 = $produtos[28] ?? ['valor_unitario' => 0, 'estoque' => 0];
            $estoque_atual = $p28['estoque'];
            $esgotado = $estoque_atual <= 0;
        ?>
        <article class="card-produto" data-produto="caderneta-bege" data-nome="Caderneta Bege" data-preco="<?= number_format($p28['valor_unitario'], 2, '.', '') ?>">
            <div class="imagem-produto">
                <?php if ($esgotado): ?>
                    <span class="badge-esgotado">Esgotado</span>
                <?php else: ?>
                    <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                <?php endif; ?>

                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/preto.webp" alt="Caderneta Bege">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Preta</h2>
                <p>Caderneta de anotações com tom bege suave e acabamento premium.</p>

                <div class="rodape-produto">
                    <strong>R$ <?= number_format($p28['valor_unitario'], 2, ',', '.') ?></strong>
                    <div class="acoes-produto">
                        <?php if ($esgotado): ?>
                            <button class="btn-comprar esgotado" disabled>Indisponível</button>
                            <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                        <?php else: ?>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=28" class="btn-comprar">COMPRAR</a>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=28" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>


        <!-- CARD 3: BLOQUINHO (ID 33) -->
        <?php 
            $p33 = $produtos[33] ?? ['valor_unitario' => 0, 'estoque' => 0];
            $estoque_atual = $p33['estoque'];
            $esgotado = $estoque_atual <= 0;
        ?>
        <article class="card-produto" data-produto="bloquinho" data-nome="Bloquinho" data-preco="<?= number_format($p33['valor_unitario'], 2, '.', '') ?>">
            <div class="imagem-produto">
                <?php if ($esgotado): ?>
                    <span class="badge-esgotado">Esgotado</span>
                <?php else: ?>
                    <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                <?php endif; ?>

                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/blc-base.webp" alt="Bloquinho">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Bloquinho</h2>
                <p>Bloquinho prático para anotações rápidas do dia a dia.</p>

                <div class="rodape-produto">
                    <strong>R$ <?= number_format($p33['valor_unitario'], 2, ',', '.') ?></strong>
                    <div class="acoes-produto">
                        <?php if ($esgotado): ?>
                            <button class="btn-comprar esgotado" disabled>Indisponível</button>
                            <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                        <?php else: ?>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=33" class="btn-comprar">COMPRAR</a>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=33" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </article>

    </section>

</main>

<?php include "_rodape.php"; ?>