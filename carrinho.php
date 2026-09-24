<?php include $url_ini . "_header.php"; ?>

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
            
            <!-- Item de Exemplo 1 -->
            <article class="item-carrinho" data-id="1" data-preco="35.00">
                <div class="item-imagem">
                    <img src="<?= $url_ini ?>img/produto1.png" alt="Caderneta de Informática">
                </div>
                <div class="item-detalhes">
                    <h3>Caderneta de Informática</h3>
                    <p class="item-categoria">Com adesivos de Informática</p>
                    <span class="preco-unitario">R$ 35,00</span>
                </div>
                <div class="item-acoes">
                    <div class="controle-qtd">
                        <button class="btn-qtd btn-menos" aria-label="Diminuir quantidade">-</button>
                        <input type="number" class="input-qtd" value="1" min="1" readonly>
                        <button class="btn-qtd btn-mais" aria-label="Aumentar quantidade">+</button>
                    </div>
                    <button class="btn-remover" title="Remover produto" aria-label="Remover produto">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                </div>
                <div class="item-subtotal">
                    <span class="label-subtotal">Subtotal:</span>
                    <span class="valor-subtotal">R$ 35,00</span>
                </div>
            </article>

            <!-- Item de Exemplo 2 -->
            <article class="item-carrinho" data-id="2" data-preco="35.00">
                <div class="item-imagem">
                    <img src="<?= $url_ini ?>img/produto2.png" alt="Caderneta de Mecânica">
                </div>
                <div class="item-detalhes">
                    <h3>Caderneta de Mecânica</h3>
                    <p class="item-categoria">Com adesivos de Mecânica</p>
                    <span class="preco-unitario">R$ 35,00</span>
                </div>
                <div class="item-acoes">
                    <div class="controle-qtd">
                        <button class="btn-qtd btn-menos" aria-label="Diminuir quantidade">-</button>
                        <input type="number" class="input-qtd" value="2" min="1" readonly>
                        <button class="btn-qtd btn-mais" aria-label="Aumentar quantidade">+</button>
                    </div>
                    <button class="btn-remover" title="Remover produto" aria-label="Remover produto">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                </div>
                <div class="item-subtotal">
                    <span class="label-subtotal">Subtotal:</span>
                    <span class="valor-subtotal">R$ 70,00</span>
                </div>
            </article>

            <!-- Mensagem de Carrinho Vazio (Oculta por padrão) -->
            <div id="carrinho-vazio" class="carrinho-vazio" style="display: none;">
                <p>Seu carrinho está vazio.</p>
                <a href="<?= $url_ini ?>produtos.php" class="btn-voltar">Ver produtos</a>
            </div>

        </section>

        <!-- Resumo da Compra -->
        <aside class="resumo-compra">
            <h2>Resumo do Pedido</h2>
            
            <div class="linha-resumo">
                <span>Subtotal</span>
                <span id="resumo-subtotal">R$ 105,00</span>
            </div>

            <div class="linha-resumo">
                <span>Frete</span>
                <span id="resumo-frete">R$ 15,00</span>
            </div>

            <div class="cupom-desconto">
                <input type="text" placeholder="Cupom de desconto" id="input-cupom">
                <button type="button" id="btn-aplicar-cupom">Aplicar</button>
            </div>

            <hr class="divisor-resumo">

            <div class="linha-resumo total">
                <span>Total</span>
                <span id="resumo-total">R$ 120,00</span>
            </div>

            <button class="btn-finalizar">Finalizar Compra</button>
            <a href="<?= $url_ini ?>produtos.php" class="link-continuar">Continuar comprando</a>
        </aside>
    </div>
</main>

<?php include $url_ini . "_rodape.php"; ?>