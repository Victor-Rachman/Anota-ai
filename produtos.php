<?php 

include "_header.php"; 
$conn = conecta(); 

?>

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

            <?php
            // Busca os produtos ativos (não excluídos) usando PDO
            $sql_prod = "SELECT id_produto, nome, descricao, valor_unitario, imagem FROM PRODUTO WHERE (excluido IS FALSE OR excluido IS NULL)";
            $stmt = $conn->query($sql_prod);
            $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($produtos && count($produtos) > 0) {
                foreach ($produtos as $produto) {
                    $id_prod = $produto['id_produto'];
                    $nome = htmlspecialchars(!empty($produto['descricao']) ? $produto['descricao'] : $produto['nome']);
                    $preco = number_format($produto['valor_unitario'], 2, ',', '.');
                    $preco_num = $produto['valor_unitario'];
                    $imagem = !empty($produto['imagem']) ? $url_ini . "img/" . $produto['imagem'] : $url_ini . "img/produto1.jpg";
            ?>

                <article
                    class="card-produto"
                    data-nome="<?= $nome ?>"
                    data-preco="<?= $preco_num ?>"
                    data-imagem-preta="<?= $imagem ?>"
                    data-imagem-kraft="<?= $imagem ?>"
                >

                    <div class="imagem-produto">
                        <img
                            src="<?= $imagem ?>"
                            alt="<?= $nome ?>"
                        >
                    </div>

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

                    <div class="informacoes-produto">

                        <div class="avaliacao">
                            <span>★★★★★</span>
                        </div>

                        <h2><?= $nome ?></h2>

                        <p>
                            Caderneta personalizada com adesivos de <?= $nome ?>.
                        </p>

                        <div class="rodape-produto">

                            <strong>R$ <?= $preco ?></strong>

                            <div class="acoes-produto">

                                <a
                                    href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id_prod ?>"
                                    class="btn-comprar"
                                >
                                    Comprar
                                </a>

                                <a
                                    href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id_prod ?>"
                                    class="btn-carrinho"
                                    aria-label="Adicionar <?= $nome ?> ao carrinho"
                                    style="display: flex; align-items: center; justify-content: center; text-decoration: none;"
                                >
                                    +
                                </a>

                            </div>

                        </div>

                    </div>

                </article>

            <?php 
                } 
            } else { 
            ?>
                <!-- Fallback de testes caso a tabela PRODUTO esteja vazia -->
                <article class="card-produto" data-nome="Informática" data-preco="15">
                    <div class="imagem-produto"><img src="<?= $url_ini ?>img/produto1.jpg" alt="Informática"></div>
                    <div class="informacoes-produto">
                        <h2>Informática</h2>
                        <div class="rodape-produto">
                            <strong>R$ 15,00</strong>
                            <div class="acoes-produto">
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=1" class="btn-comprar">Comprar</a>
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=1" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php } ?>

        </section>

    </main>

    <div class="modal-produto" id="modalProduto">
        <button class="modal-fechar" id="modalFechar" aria-label="Fechar">&times;</button>
        <button class="modal-seta modal-esquerda" id="modalAnterior" aria-label="Imagem anterior">&#10094;</button>
        <div class="modal-conteudo">
            <img src="" alt="" id="imagemModal" class="imagem-modal">
        </div>
        <button class="modal-seta modal-direita" id="modalProxima" aria-label="Próxima imagem">&#10095;</button>
    </div>

<?php include "_rodape.php"; ?>