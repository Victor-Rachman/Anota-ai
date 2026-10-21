<?php include "_header.php";
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/home.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="icon" href="<?= $url_ini ?>img/logo-oficial.webp" type="image/jpeg">

<main>

    <!-- PAINEL DO ADMINISTRADOR -->

    <?php if (isset($_SESSION['CarvalhosUnidos']) && $_SESSION['CarvalhosUnidos'] === true): ?>

        <section class="painel-admin">

            <header class="titulo-secao">
                <h2>Painel de Administração</h2>
                <p>Acesse rapidamente as áreas de gerenciamento.</p>
            </header>

            <div class="botoes-admin">

                <a href="<?= $url_ini ?>usuarios/usuarios.php" class="botao-admin">

                    <span class="icone-admin">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5"></circle>
                            <path d="M5 20c0-3.5 2.8-6 7-6s7 2.5 7 6"></path>
                        </svg>

                    </span>

                    <span>
                        <strong>Usuários</strong>
                        <small>Gerenciar usuários</small>
                    </span>

                </a>


                <a href="<?= $url_ini ?>produtos/produtos.php" class="botao-admin">

                    <span class="icone-admin">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 12.5V20a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7.5"></path>
                            <path d="M3 7h18l-2 5H5L3 7Z"></path>
                            <path d="M7 7l1-4h8l1 4"></path>
                        </svg>

                    </span>

                    <span>
                        <strong>Produtos</strong>
                        <small>Gerenciar produtos</small>
                    </span>

                </a>


                <a href="<?= $url_ini ?>entradas/entradas.php" class="botao-admin">

                    <span class="icone-admin">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 7h16v13H4z"></path>
                            <path d="M8 7V4h8v3"></path>
                            <path d="M12 11v6"></path>
                            <path d="M9.5 14.5 12 17l2.5-2.5"></path>
                        </svg>

                    </span>

                    <span>
                        <strong>Entradas</strong>
                        <small>Gerenciar entradas</small>
                    </span>

                </a>
                <a href="<?= $url_ini ?>dashboard.php" class="botao-admin">
                    <span class="icone-admin">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 11l3 3L22 4"></path>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                    <span>
                        <strong>Confirmar Pedidos</strong>
                        <small>Retirada e baixa de estoque</small>
                    </span>
                </a>

            </div>

        </section>

    <?php endif; ?>


    <!--
         BANNER
         -->

    <section class="banner" aria-label="Destaques da Anota Aí">

        <div class="slide ativo">
            <img src="img/cupom-anotaai.webp" alt="Anota Aí - Cupom de desconto">
        </div>

        <div class="slide ">
            <img src="img/Banner.webp" alt="Anota Aí - Feita para seus momentos">
        </div>

        <div class="slide">
            <img src="img/Banner2.webp" alt="Anota Aí - Suas ideias do seu jeito">
        </div>

        <div class="slide">
            <img src="img/bannerBlocos.webp" alt="Anota Aí - Blocos">
        </div>


        <div class="indicadores-banner" aria-label="Navegação dos banners">

            <button
                class="indicador-banner ativo"
                type="button"
                aria-label="Ir para o banner 1">
            </button>

            <button
                class="indicador-banner"
                type="button"
                aria-label="Ir para o banner 2">
            </button>

            <button
                class="indicador-banner"
                type="button"
                aria-label="Ir para o banner 3">
            </button>

            <button
                class="indicador-banner"
                type="button"
                aria-label="Ir para o banner 4">
            </button>

        </div>

    </section>


    <!-- =
         PRODUTOS
         = -->

    <section class="produtos">

        <header class="titulo-secao">

            <h2>Produtos em destaque</h2>

            <p>
                Escolha sua caderneta personalizada.
            </p>

        </header>


        <div class="carrossel-produtos">

            <button
                class="seta-produto"
                id="btnVoltar"
                aria-label="Produtos anteriores">
                ❮
            </button>


            <div class="produtos-viewport">

                <div
                    class="produtos-container"
                    id="produtos">

                    <article class="produto">

                        <img
                            src="img/produto1.webp"
                            alt="Caderneta personalizada de Informática">

                        <h3>Informática</h3>

                        <p>
                            Caderneta personalizada com adesivos de Informática.
                        </p>

                        <a href="produtos.php">
                            Ver produto
                        </a>

                    </article>


                    <article class="produto">

                        <img
                            src="img/produto2-2.webp"
                            alt="Caderneta personalizada de Mecânica">

                        <h3>Mecânica</h3>

                        <p>
                            Caderneta personalizada com adesivos de Mecânica.
                        </p>

                        <a href="produtos.php">
                            Ver produto
                        </a>

                    </article>


                    <article class="produto">

                        <img
                            src="img                                                           /blc-ele.webp"
                            alt="Caderneta personalizada de Eletrônica">

                        <h3>Eletrônica</h3>

                        <p>
                            Caderneta personalizada com adesivos de Eletrônica.
                        </p>

                        <a href="produtos.php">
                            Ver produto
                        </a>

                    </article>


                    <article class="produto">

                        <img
                            src="img/preto.webp"
                            alt="Caderneta personalizada">

                        <h3>Modelo base</h3>

                        <p>
                            Caderneta versátil para o seu dia a dia.
                        </p>

                        <a href="produtos.php">
                            Ver produto
                        </a>

                    </article>

                </div>

            </div>


            <button
                class="seta-produto"
                id="btnAvancar"
                aria-label="Próximos produtos">
                ❯
            </button>

        </div>

    </section>


    <!-- =
         DIFERENCIAIS
         = -->

    <section class="diferenciais">

        <header class="titulo-secao">

            <h2>
                Por que escolher a Anota Aí?
            </h2>

            <p>
                Pensamos em produtos feitos para estudantes.
            </p>

        </header>

    </section>


    <!-- =
         VÍDEO
         = -->

    <section class="video">

        <header class="titulo-secao">

            <h2>
                Conheça nossos cadernos
            </h2>

            <p>
                Saiba mais sobre os detalhes do produto.
            </p>

        </header>


        <div class="video-container">
            <iframe
                src="https://www.youtube.com/embed/pX-5XrZwdJ4"
                title="Vídeo do YouTube"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>

    </section>


    <!-- =
         CHAMADA
         = -->

    <section class="chamada">

        <h2>Gostou?</h2>

        <p>
            Encontre a caderneta perfeita para você.
        </p>

        <a href="produtos.php">
            Ver todos os produtos
        </a>

    </section>

</main>

<?php include "_rodape.php"; ?>