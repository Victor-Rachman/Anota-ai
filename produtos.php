<?php include "_header.php"; ?>

    <link rel="stylesheet" href="<?= $url_ini ?>css/produtos.css">
    <link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
    <script src="<?= $url_ini ?>js/global.js" defer></script>
    <script src="<?= $url_ini ?>js/produtos.js" defer></script>

    <main class="pagina-produtos">

        <section class="cabecalho-produtos">

            <div class="titulo-produtos">
                <h1>Nossos Produtos</h1>

                <p>
                    Encontre a caderneta perfeita para acompanhar
                    seus estudos e sua rotina.
                </p>
            </div>

            <select id="ordenarProdutos">
                <option value="padrao">Ordenar por</option>
                <option value="menor-preco">Menor preço</option>
                <option value="maior-preco">Maior preço</option>
                <option value="nome">Nome</option>
            </select>

        </section>


        <section class="lista-produtos" aria-label="Produtos">


            <!-- INFORMÁTICA -->
            <article
                class="card-produto"
                data-nome="Informática"
                data-preco="15"
                data-imagem-preta="img/produto1.jpg"
                data-imagem-kraft="img/produto1-2.jpg"
            >

                <div class="imagem-produto">
                    <img
                        src="img/produto1.jpg"
                        alt="Caderneta personalizada de Informática"
                    >
                </div>

                <div class="informacoes-produto">

                    <div class="avaliacao">
                        <span>★★★★★</span>
                    </div>

                    <h2>Informática</h2>

                    <p>
                        Caderneta personalizada com adesivos
                        de Informática.
                    </p>

                    <div class="rodape-produto">

                        <strong>R$ 15,00</strong>

                        <div class="seletor-cores" aria-label="Escolha a cor da caderneta">

                            <button
                                type="button"
                                class="cor-caderno cor-preta selecionada"
                                data-cor="Preta"
                                aria-label="Caderneta preta"
                                title="Preta"
                            ></button>

                            <button
                                type="button"
                                class="cor-caderno cor-kraft"
                                data-cor="Kraft"
                                aria-label="Caderneta kraft"
                                title="Kraft"
                            ></button>

                        </div>

                        <div class="acoes-produto">

                            <a
                                href="<?= $url_ini ?>carrinho.php"
                                class="btn-comprar"
                            >
                                Comprar
                            </a>

                            <button
                                type="button"
                                class="btn-carrinho"
                                aria-label="Adicionar Informática ao carrinho"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </div>

            </article>


            <!-- MECÂNICA -->
            <article
                class="card-produto"
                data-nome="Mecânica"
                data-preco="15"
                data-imagem-preta="img/produto2.jpg"
                data-imagem-kraft="img/produto2-2.jpg"
            >

                <div class="imagem-produto">
                    <img
                        src="img/produto2.jpg"
                        alt="Caderneta personalizada de Mecânica"
                    >
                </div>

                <div class="informacoes-produto">

                    <div class="avaliacao">
                        <span>★★★★★</span>
                    </div>

                    <h2>Mecânica</h2>

                    <p>
                        Caderneta personalizada com adesivos
                        de Mecânica.
                    </p>

                    <div class="rodape-produto">

                        <strong>R$ 15,00</strong>

                        <div class="seletor-cores" aria-label="Escolha a cor da caderneta">

                            <button
                                type="button"
                                class="cor-caderno cor-preta selecionada"
                                data-cor="Preta"
                                aria-label="Caderneta preta"
                                title="Preta"
                            ></button>

                            <button
                                type="button"
                                class="cor-caderno cor-kraft"
                                data-cor="Kraft"
                                aria-label="Caderneta kraft"
                                title="Kraft"
                            ></button>

                        </div>

                        <div class="acoes-produto">

                            <a
                                href="<?= $url_ini ?>carrinho.php"
                                class="btn-comprar"
                            >
                                Comprar
                            </a>

                            <button
                                type="button"
                                class="btn-carrinho"
                                aria-label="Adicionar Mecânica ao carrinho"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </div>

            </article>


            <!-- ELETRÔNICA -->
            <article
                class="card-produto"
                data-nome="Eletrônica"
                data-preco="15"
                data-imagem-preta="img/produto3.jpg"
                data-imagem-kraft="img/produto3-2.jpg"
            >

                <div class="imagem-produto">
                    <img
                        src="img/produto3.jpg"
                        alt="Caderneta personalizada de Eletrônica"
                    >
                </div>

                <div class="informacoes-produto">

                    <div class="avaliacao">
                        <span>★★★★★</span>
                    </div>

                    <h2>Eletrônica</h2>

                    <p>
                        Caderneta personalizada com adesivos
                        de Eletrônica.
                    </p>

                    <div class="rodape-produto">

                        <strong>R$ 15,00</strong>

                        <div class="seletor-cores" aria-label="Escolha a cor da caderneta">

                            <button
                                type="button"
                                class="cor-caderno cor-preta selecionada"
                                data-cor="Preta"
                                aria-label="Caderneta preta"
                                title="Preta"
                            ></button>

                            <button
                                type="button"
                                class="cor-caderno cor-kraft"
                                data-cor="Kraft"
                                aria-label="Caderneta kraft"
                                title="Kraft"
                            ></button>

                        </div>

                        <div class="acoes-produto">

                            <a
                                href="<?= $url_ini ?>carrinho.php"
                                class="btn-comprar"
                            >
                                Comprar
                            </a>

                            <button
                                type="button"
                                class="btn-carrinho"
                                aria-label="Adicionar Eletrônica ao carrinho"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </div>

            </article>


            <!-- MODELO BASE -->
            <article
                class="card-produto"
                data-nome="Modelo Base"
                data-preco="15"
                data-imagem-preta="img/produto4.jpg"
                data-imagem-kraft="img/produto4-2.jpg"
            >

                <div class="imagem-produto">
                    <img
                        src="img/produto4.jpg"
                        alt="Caderneta modelo base"
                    >
                </div>

                <div class="informacoes-produto">

                    <div class="avaliacao">
                        <span>★★★★★</span>
                    </div>

                    <h2>Modelo Base</h2>

                    <p>
                        Caderneta versátil para o seu
                        dia a dia.
                    </p>

                    <div class="rodape-produto">

                        <strong>R$ 15,00</strong>

                        <div class="seletor-cores" aria-label="Escolha a cor da caderneta">

                            <button
                                type="button"
                                class="cor-caderno cor-preta selecionada"
                                data-cor="Preta"
                                aria-label="Caderneta preta"
                                title="Preta"
                            ></button>

                            <button
                                type="button"
                                class="cor-caderno cor-kraft"
                                data-cor="Kraft"
                                aria-label="Caderneta kraft"
                                title="Kraft"
                            ></button>

                        </div>

                        <div class="acoes-produto">

                            <a
                                href="<?= $url_ini ?>carrinho.php"
                                class="btn-comprar"
                            >
                                Comprar
                            </a>

                            <button
                                type="button"
                                class="btn-carrinho"
                                aria-label="Adicionar Modelo Base ao carrinho"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </div>

            </article>

        </section>

    </main>


    <!-- =========================================
        MODAL DE VISUALIZAÇÃO DO PRODUTO
    ========================================= -->

    <div class="modal-produto" id="modalProduto">

        <button class="modal-fechar" id="modalFechar" aria-label="Fechar">
            &times;
        </button>

        <button
            class="modal-seta modal-esquerda"
            id="modalAnterior"
            aria-label="Imagem anterior"
        >
            &#10094;
        </button>

        <div class="modal-conteudo">

            <img
                src=""
                alt=""
                id="imagemModal"
                class="imagem-modal"
            >

        </div>

        <button
            class="modal-seta modal-direita"
            id="modalProxima"
            aria-label="Próxima imagem"
        >
            &#10095;
        </button>

    </div>

<?php include "_rodape.php"; ?>