<?php include "_header.php"; ?>

<link rel="stylesheet" href="<?= $url_ini ?>css/home.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="icon" href="<?= $url_ini ?>img/logo-oficial.jpg" type="image/jpeg">

<main>

    <!-- ==========================================
         PAINEL DO ADMINISTRADOR
         ========================================== -->

    <?php if (isset($_SESSION['sessaoAdmin']) && $_SESSION['sessaoAdmin'] === true): ?>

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

</div>

        </section>

    <?php endif; ?>


    <!-- ==========================================
         BANNER
         ========================================== -->

    <section class="banner" aria-label="Destaques da Anota Aí">

        <div class="slide ativo">

            <img src="img.png" alt="Cadernetas personalizadas da Anota Aí">

            <div class="texto-banner">

                <h1>Anota Aí</h1>

                <p>
                    Cadernetas personalizadas para deixar seus estudos
                    ainda mais a sua cara.
                </p>

                <a href="produtos.php">
                    Conheça nossos produtos
                </a>

            </div>

        </div>


        <div class="slide">

            <img
                src="img/banner2.png"
                alt="Cadernetas personalizadas para diferentes cursos"
            >

            <div class="texto-banner">

                <h2>Seu curso, seu estilo.</h2>

                <p>
                    Encontre uma caderneta que combine com você.
                </p>

                <a href="produtos.php">
                    Ver produtos
                </a>

            </div>

        </div>


        <div class="slide">

            <img
                src="img/banner3.png"
                alt="Produtos personalizados da Anota Aí"
            >

            <div class="texto-banner">

                <h2>Organize suas ideias.</h2>

                <p>
                    Tenha suas anotações sempre com você.
                </p>

                <a href="produtos.php">
                    Comprar agora
                </a>

            </div>

        </div>


        <button
            class="seta-banner anterior"
            aria-label="Slide anterior"
        >
            ❮
        </button>

        <button
            class="seta-banner proximo"
            aria-label="Próximo slide"
        >
            ❯
        </button>

    </section>


    <!-- ==========================================
         PRODUTOS
         ========================================== -->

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
                aria-label="Produtos anteriores"
            >
                ❮
            </button>


            <div class="produtos-viewport">

                <div
                    class="produtos-container"
                    id="produtos"
                >

                    <article class="produto">

                        <img
                            src="img/produto1.png"
                            alt="Caderneta personalizada de Informática"
                        >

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
                            src="img/produto2.png"
                            alt="Caderneta personalizada de Mecânica"
                        >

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
                            src="img/produto3.png"
                            alt="Caderneta personalizada de Eletrônica"
                        >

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
                            src="img/produto4.png"
                            alt="Caderneta personalizada"
                        >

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
                aria-label="Próximos produtos"
            >
                ❯
            </button>

        </div>

    </section>


    <!-- ==========================================
         DIFERENCIAIS
         ========================================== -->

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


    <!-- ==========================================
         VÍDEO
         ========================================== -->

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
                src="https://www.youtube.com/embed/VIDEO_AQUI"
                title="Vídeo de apresentação da Anota Aí"
                allowfullscreen
            >
            </iframe>

        </div>

    </section>


    <!-- ==========================================
         CHAMADA
         ========================================== -->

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