<?php include "_header.php"; ?>

<link rel="stylesheet" href="<?= $url_ini ?>css/global.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/carrinho.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="icon" href="<?= $url_ini ?>img/logo-oficial.jpg" type="image/jpeg">

<script src="<?= $url_ini ?>js/carrinho.js" defer></script>

<main class="container-carrinho">
    <header class="titulo-secao">
        <h1>Meu Carrinho</h1>
        <p>Confira seus itens antes de finalizar a compra.</p>
    </header>

    <div class="carrinho-grid">

        <!-- Lista de Produtos -->
        <section class="carrinho-itens" aria-label="Itens do carrinho">

            <div id="lista-carrinho"></div>

            <!-- Mensagem de Carrinho Vazio -->
            <div id="carrinho-vazio" class="carrinho-vazio">
                <p>Seu carrinho está vazio.</p>
                <a href="<?= $url_ini ?>produtos.php" class="btn-voltar">
                    Ver produtos
                </a>
            </div>

        </section>

        <h1>PAGINA ILUSTRATIVA. EM DESENVOLVIMENTO. NÃO É POSSIVEL REALIZAR TRANSAÇÕES. OBRIGADO PELA COMPREENÇÃO! </h1>

        <!-- Resumo da Compra -->
        <aside class="resumo-compra">

            <h2>Resumo do Pedido</h2>

            <div class="linha-resumo">
                <span>Subtotal</span>
                <span id="resumo-subtotal">R$ 0,00</span>
            </div>

            <div class="linha-resumo">
                <span>Frete</span>
                <span id="resumo-frete">R$ 15,00</span>
            </div>

            <div class="cupom-desconto">
                <input
                    type="text"
                    placeholder="Cupom de desconto"
                    id="input-cupom"
                >

                <button
                    type="button"
                    id="btn-aplicar-cupom"
                >
                    Aplicar
                </button>
            </div>

            <hr class="divisor-resumo">

            <div class="linha-resumo total">
                <span>Total</span>
                <span id="resumo-total">R$ 0,00</span>
            </div>

            <button class="btn-finalizar">
                Finalizar Compra
            </button>

            <a
                href="<?= $url_ini ?>produtos.php"
                class="link-continuar"
            >
                Continuar comprando
            </a>

        </aside>

    </div>
</main>

<?php include "_rodape.php"; ?>