<?php
include "_header.php";

$conn = conecta();

// Calcula o estoque atual de cada produto (28, 29, 33) no banco
$select = $conn->query("
    SELECT 
        p.id_produto, 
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
$estoques = $select->fetchAll(PDO::FETCH_KEY_PAIR);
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
        <article class="card-produto" data-produto="caderneta-preto" data-nome="Caderneta Preto" data-preco="14.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/bege.webp" alt="Caderneta Preto">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Bege</h2>
                <p>Caderneta de anotações com capa dura preta elegante e papel de alta gramatura.</p>

                <div class="rodape-produto">
                    <strong>R$ 14,00</strong>
                    <div class="acoes-produto">
                        <?php if (isset($estoques[29]) && $estoques[29] <= 0): ?>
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
        <article class="card-produto" data-produto="caderneta-bege" data-nome="Caderneta Bege" data-preco="14.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/preto.webp" alt="Caderneta Bege">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Preta</h2>
                <p>Caderneta de anotações com tom bege suave e acabamento premium.</p>

                <div class="rodape-produto">
                    <strong>R$ 14,00</strong>
                    <div class="acoes-produto">
                        <?php if (isset($estoques[28]) && $estoques[28] <= 0): ?>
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
        <article class="card-produto" data-produto="bloquinho" data-nome="Bloquinho" data-preco="20.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                <img src="<?= $url_ini ?>img/blc-base.webp" alt="Bloquinho">
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Bloquinho</h2>
                <p>Bloquinho prático para anotações rápidas do dia a dia.</p>

                <div class="rodape-produto">
                    <strong>R$ 13,00</strong>
                    <div class="acoes-produto">
                        <?php if (isset($estoques[33]) && $estoques[33] <= 0): ?>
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