<?php include "_header.php"; ?>

<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/sobre.css">
<script src="<?= $url_ini ?>js/global.js" defer></script>

<main class="pagina-sobre">

    <!-- TÍTULO DA PÁGINA -->
    <section class="sobre-apresentacao">

        <div class="sobre-apresentacao-conteudo">

            <p class="sobre-etiqueta">CONHEÇA A ANOTA AÍ</p>

            <h1>Mais do que cadernetas, guardamos suas ideias.</h1>

            <p class="texto-introducao">
                A Anota Aí nasceu com a ideia de transformar algo presente
                no dia a dia dos estudantes em um produto que também
                representasse sua identidade.
            </p>

        </div>

    </section>


    <!-- QUEM SOMOS -->
    <section class="sobre-secao quem-somos">

        <div class="sobre-texto">

            <p class="sobre-etiqueta">QUEM SOMOS</p>

            <h2>Uma ideia feita por estudantes, para estudantes.</h2>

            <p>
                A Anota Aí é uma empresa criada a partir de um projeto
                escolar, com o objetivo de desenvolver um e-commerce e
                criar produtos voltados para o público estudantil.
            </p>

            <p>
                Nossa ideia é oferecer cadernetas personalizadas que
                representem diferentes áreas de estudo, tornando um objeto
                simples do cotidiano em algo mais pessoal e especial.
            </p>

        </div>


        <!-- IMAGEM -->
        <div class="sobre-imagem">

            <img
                src="img/produto1.jpg"
                alt="Cadernetas personalizadas da Anota Aí"
            >

        </div>

    </section>


    <!-- NOSSA HISTÓRIA -->
    <section class="sobre-secao nossa-historia">

        <div class="sobre-imagem historia-imagem">

            <img
                src="img/nos.jpg"
                alt="Criação do projeto Anota Aí"
            >

        </div>


        <div class="sobre-texto">

            <p class="sobre-etiqueta">NOSSA HISTÓRIA</p>

            <h2>Uma ideia que começou na escola.</h2>

            <p>
                A Anota Aí surgiu a partir de um projeto desenvolvido
                pelos alunos do curso técnico, onde o desafio era criar
                uma empresa e desenvolver um e-commerce completo.
            </p>

            <p>
                A partir desse desafio, pensamos em um produto que tivesse
                relação com a rotina dos estudantes e que também pudesse
                representar os cursos presentes em nossa escola.
            </p>

        </div>

    </section>


    <!-- DESENVOLVEDORES legais -->
    <section class="desenvolvedores">

        <div class="desenvolvedores-cabecalho">

            <p class="sobre-etiqueta">QUEM ESTÁ POR TRÁS</p>

            <h2>Conheça os desenvolvedores</h2>

            <p>
                A Anota Aí foi planejada e desenvolvida por uma equipe
                de estudantes que transformou uma ideia em um projeto completo.
            </p>

        </div>


        <div class="desenvolvedores-grid">

            <!-- LEONARDO -->
            <article class="desenvolvedor-card">

                <div class="desenvolvedor-foto">

                    <img
                        src="img/desenvolvedores/leonardo.jpg"
                        alt="Foto de Leonardo Dalastti"
                    >

                </div>

                <div class="desenvolvedor-info">

                    <h3>Leonardo Dalastti</h3>

                    <p>Desenvolvedor</p>

                </div>

            </article>


            <!-- MICAEL -->
            <article class="desenvolvedor-card">

                <div class="desenvolvedor-foto">

                    <img
                        src="img/desenvolvedores/micael.jpg"
                        alt="Foto de Micael Oliveira"
                    >

                </div>

                <div class="desenvolvedor-info">

                    <h3>Micael Oliveira</h3>

                    <p>Desenvolvedor</p>

                </div>

            </article>


            <!-- RAFAELA -->
            <article class="desenvolvedor-card">

                <div class="desenvolvedor-foto">

                    <img
                        src="img/desenvolvedores/rafaela.jpg"
                        alt="Foto de Rafaela Berbel"
                    >

                </div>

                <div class="desenvolvedor-info">

                    <h3>Rafaela Berbel</h3>

                    <p>Desenvolvedora</p>

                </div>

            </article>


            <!-- VITOR -->
            <article class="desenvolvedor-card">

                <div class="desenvolvedor-foto">

                    <img
                        src="img/desenvolvedores/vitor.jpg"
                        alt="Foto de Vitor El Rachman"
                    >

                </div>

                <div class="desenvolvedor-info">

                    <h3>Vitor El Rachman</h3>

                    <p>Desenvolvedor</p>

                </div>

            </article>


            <!-- WILLIAN -->
            <article class="desenvolvedor-card">

                <div class="desenvolvedor-foto">

                    <img
                        src="img/desenvolvedores/willian.jpg"
                        alt="Foto de Willian Omati"
                    >

                </div>

                <div class="desenvolvedor-info">

                    <h3>Willian Omati</h3>

                    <p>Desenvolvedor</p>

                </div>

            </article>

        </div>

    </section>


    <!-- FRASE DE DESTAQUE -->
    <section class="sobre-destaque">

        <p>
            "Toda grande ideia começa com uma anotação."
        </p>

        <span>— Anota Aí</span>

    </section>


    <!-- CHAMADA FINAL -->
    <section class="chamada-sobre">

        <h2>Agora que você já conhece a gente...</h2>

        <p>
            Que tal conhecer as cadernetas que criamos para você?
        </p>

        <a href="<?= $url_ini ?>produtos.php">
            Conheça nossos produtos
        </a>

    </section>

</main>

<?php include "_rodape.php"; ?>