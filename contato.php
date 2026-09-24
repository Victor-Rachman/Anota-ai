<?php include $url_ini . "_header.php"; ?>

    <link rel="stylesheet" href="<?= $url_ini ?>css/contato.css">
    <link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
    <script src="<?= $url_ini ?>js/global.js" defer></script>

    <!-- CONTEÚDO DA PÁGINA -->
    <main class="pagina-contato">

        <!-- APRESENTAÇÃO -->
        <section class="contato-apresentacao">

            <div class="contato-apresentacao-conteudo">

                <p class="contato-etiqueta">FALE CONOSCO</p>

                <h1>Estamos sempre prontos para conversar.</h1>

                <p class="texto-introducao">
                    Tem alguma dúvida, sugestão ou precisa falar com a nossa
                    equipe? Entre em contato conosco através dos nossos canais.
                </p>

            </div>

        </section>


        <!-- INFORMAÇÕES DE CONTATO -->
        <section class="informacoes-contato">


            <!-- E-MAIL -->
            <article class="card-contato">

                <div class="icone-contato icone-email">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <rect x="3"
                              y="5"
                              width="18"
                              height="14"
                              rx="2"/>

                        <path d="M3 7l9 6 9-6"/>

                    </svg>

                </div>

                <h2>E-mail</h2>

                <p>
                    Entre em contato conosco por e-mail.
                </p>

                <a href="mailto:anotaailtda@gmail.com">
                    anotaailtda@gmail.com
                </a>

            </article>


            <!-- TELEFONE -->
            <article class="card-contato">

                <div class="icone-contato icone-telefone">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M22 16.92v3
                                 a2 2 0 0 1-2.18 2
                                 19.79 19.79 0 0 1-8.63-3.07
                                 19.5 19.5 0 0 1-6-6
                                 19.79 19.79 0 0 1-3.07-8.67
                                 A2 2 0 0 1 4.11 2h3
                                 a2 2 0 0 1 2 1.72
                                 c.12.9.33 1.78.62 2.63
                                 a2 2 0 0 1-.45 2.11
                                 L8 9.91
                                 a16 16 0 0 0 6 6
                                 l1.45-1.45
                                 a2 2 0 0 1 2.11-.45
                                 c.85.29 1.73.5 2.63.62
                                 A2 2 0 0 1 22 16.92z"/>

                    </svg>

                </div>

                <h2>Telefone</h2>

                <p>
                    Fale diretamente com a nossa equipe.
                </p>

                <a href="tel:+5514991890995">
                    (14) 99189-0995
                </a>

            </article>


            <!-- INSTAGRAM -->
            <article class="card-contato">

                <div class="icone-contato icone-instagram">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <rect x="2"
                              y="2"
                              width="20"
                              height="20"
                              rx="5"/>

                        <circle cx="12"
                                cy="12"
                                r="4"/>

                        <circle cx="17.5"
                                cy="6.5"
                                r="1"/>

                    </svg>

                </div>

                <h2>Instagram</h2>

                <p>
                    Acompanhe nossas novidades e produtos.
                </p>

                <a href="https://www.instagram.com/anotaai_ltda" target="_blank">
                    @anotaai_ltda
                </a>

            </article>

        </section>


        <!-- MENSAGEM FINAL -->
        <section class="contato-chamada">

            <div>

                <p class="contato-etiqueta">ANOTA AÍ</p>

                <h2>Sua opinião também faz parte da nossa história.</h2>

                <p>
                    Estamos sempre abertos a dúvidas, sugestões e novas ideias.
                    Entre em contato com a gente!
                </p>

            </div>

        </section>

    </main>
<?php include $url_ini . "_rodape.php"; ?>