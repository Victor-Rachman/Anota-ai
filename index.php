
<?php include "_header.php"; ?>

    <link rel="stylesheet" href="<?= $url_ini ?>css/home.css">
    <link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
    <link rel="icon" href="<?= $url_ini ?>img/logo-oficial.jpg" type="image/jpeg">
    <main>
        <section class="banner" aria-label="Destaques da Anota Aí">
            <div class="slide ativo">
                <img src="<?= $url_ini ?>img.png" alt="Cadernetas personalizadas da Anota Aí">
                <div class="texto-banner">
                    <h1>Anota Aí</h1>
                    <p>Cadernetas personalizadas para deixar seus estudos ainda mais a sua cara.</p>
                    <a href="produtos.php">Conheça nossos produtos</a>
                </div>
            </div>
            <div class="slide">
                <img src="<?= $url_ini ?>img/banner2.png" alt="Cadernetas personalizadas para diferentes cursos">
                <div class="texto-banner">
                    <h2>Seu curso, seu estilo.</h2>
                    <p>Encontre uma caderneta que combine com você.</p>
                    <a href="<?= $url_ini ?>produtos.php">Ver produtos</a>
                </div>
            </div>
            <div class="slide">
                <img src="<?= $url_ini ?>img/banner3.png" alt="Produtos personalizados da Anota Aí">
                <div class="texto-banner">
                    <h2>Organize suas ideias.</h2>
                    <p>Tenha suas anotações sempre com você.</p>
                    <a href="<?= $url_ini ?>produtos.php">Comprar agora</a>
                </div>
            </div>
            <button class="seta-banner anterior" aria-label="Slide anterior">❮</button>
            <button class="seta-banner proximo" aria-label="Próximo slide">❯</button>
        </section>
        
        <section class="produtos">
            <header class="titulo-secao">
                <h2>Produtos em destaque</h2>
                <p>Escolha sua caderneta personalizada.</p>
            </header>
            
            <div class="carrossel-produtos">
                <button class="seta-produto" id="btnVoltar" aria-label="Produtos anteriores">❮</button>
                
                <div class="produtos-viewport"> 
                    <div class="produtos-container" id="produtos">
                        <article class="produto">
                            <img src="<?= $url_ini ?>img/produto1.png" alt="Caderneta personalizada de Informática">
                            <h3>Informática</h3>
                            <p>Caderneta personalizada com adesivos de Informática.</p>
                            <a href="<?= $url_ini ?>produtos.php">Ver produto</a>
                        </article>
                        
                        <article class="produto">
                            <img src="<?= $url_ini ?>img/produto2.png" alt="Caderneta personalizada de Mecânica">
                            <h3>Mecânica</h3>
                            <p>Caderneta personalizada com adesivos de Mecânica.</p>
                            <a href="<?= $url_ini ?>produtos.php">Ver produto</a>
                        </article>
                        
                        <article class="produto">
                            <img src="<?= $url_ini ?>img/produto3.png" alt="Caderneta personalizada de Eletrônica">
                            <h3>Eletrônica</h3>
                            <p>Caderneta personalizada com adesivos de Eletrônica.</p>
                            <a href="<?= $url_ini ?>produtos.php">Ver produto</a>
                        </article>
                        
                        <article class="produto">
                            <img src="img/produto4.png" alt="Caderneta personalizada">
                            <h3>Modelo base</h3>
                            <p>Caderneta versátil para o seu dia a dia.</p>
                            <a href="<?= $url_ini ?>produtos.php">Ver produto</a>
                        </article>
                    </div>
                </div>

                <button class="seta-produto" id="btnAvancar" aria-label="Próximos produtos">❯</button>
            </div>
        </section>
        <section class="diferenciais">
            <header class="titulo-secao">
                <h2>Por que escolher a Anota Aí?</h2>
                <p>Pensamos em produtos feitos para estudantes.</p>
            </header>
        </section>

        <section class="video">
            <header class="titulo-secao">
                <h2>Conheça nossos cadernos</h2>
                <p>Saiba mais sobre os detalhes do produto.</p>
            </header>
            <div class="video-container">
                <iframe src="https://www.youtube.com/embed/VIDEO_AQUI" title="Vídeo de apresentação da Anota Aí" allowfullscreen></iframe>
            </div>
        </section>

        <section class="chamada">
            <h2>Gostou?</h2>
            <p>Encontre a caderneta perfeita para você.</p>
            <a href="produtos.php">Ver todos os produtos</a>
        </section>
    </main>
    <?php include $url_ini."_rodape.php"; ?>
