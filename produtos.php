<?php
include "_header.php";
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

        <!-- CARD 1: CADERNETA Bege -->
        <article class="card-produto" data-produto="caderneta-preto" data-nome="Caderneta Preto" data-preco="35.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                
                <!-- Foto Inicial (coloque o caminho da Foto 1) -->
                <img src="../img/produtos/bege.webp" alt="Caderneta Preto">
                
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Bege</h2>
                <p>Caderneta de anotações com capa dura preta elegante e papel de alta gramatura.</p>

                <div class="rodape-produto">
                    <strong>R$ 35,00</strong>
                    <div class="acoes-produto">
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=29" class="btn-comprar">COMPRAR</a>
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=29" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                    </div>
                </div>
            </div>
        </article>


        <!-- CARD 2: CADERNETA Preto -->
        <article class="card-produto" data-produto="caderneta-bege" data-nome="Caderneta Bege" data-preco="35.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                
                <!-- Foto Inicial (coloque o caminho da Foto 5) -->
                <img src="../img/produtos/preto.webp" alt="Caderneta Bege">
                
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Caderneta Preta</h2>
                <p>Caderneta de anotações com tom bege suave e acabamento premium.</p>

                <div class="rodape-produto">
                    <strong>R$ 35,00</strong>
                    <div class="acoes-produto">
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=28" class="btn-comprar">COMPRAR</a>
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=28" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                    </div>
                </div>
            </div>
        </article>


        <!-- CARD 3: BLOQUINHO -->
        <article class="card-produto" data-produto="bloquinho" data-nome="Bloquinho" data-preco="20.00">
            <div class="imagem-produto">
                <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">&#10094;</button>
                
                <!-- Foto Inicial (coloque o caminho da Foto 9) -->
                <img src="../img/produtos/blc-base.webp" alt="Bloquinho">
                
                <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">&#10095;</button>
            </div>

            <div class="informacoes-produto">
                <h2>Bloquinho</h2>
                <p>Bloquinho prático para anotações rápidas do dia a dia.</p>

                <div class="rodape-produto">
                    <strong>R$ 20,00</strong>
                    <div class="acoes-produto">
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=33" class="btn-comprar">COMPRAR</a>
                        <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=33" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                </div>
            </div>
        </article>

    </section>

</main>

<?php include "_rodape.php"; ?>