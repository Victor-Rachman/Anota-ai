<?php
<<<<<<< HEAD

include "_header.php";
$conn = conecta();

// Mapeamento estático das imagens por ID do produto
$galeria_fixa = [
    28 => ['img/produtos/preto.webp', 'img/produtos/inf-preto.webp', 'img/produtos/mec-preto.webp', 'img/produtos/ele-preto.webp'], // ID 28 (caderneta preta)
    29 => ['img/produtos/bege.webp', 'img/produtos/inf-bege.webp', 'img/produtos/mec-bege.webp', 'img/produtos/ele-bege.webp'],   // ID 29 (caderneta bege)
    33 => ['img/produtos/blc-base.webp', 'img/produtos/blc-inf.webp', 'img/produtos/blc-mec.webp', 'img/produtos/blc-ele.webp']   // ID 33 (bloco de notas)
];

// Busca o estoque disponível real de cada adesivo no PostgreSQL
$sql_est_adesivos = "
    SELECT 
        a.nome,
        (
            COALESCE((SELECT SUM(ea.quantidade) FROM ENTRADA_ADESIVO ea WHERE ea.fk_adesivo = a.id_adesivo), 0) -
            COALESCE((
                SELECT SUM(cp.quantidade) 
                FROM COMPRA_PRODUTO cp 
                JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                WHERE cp.adesivo = a.nome AND c.status IN ('reservado', 'entregue')
            ), 0)
        ) AS estoque
    FROM ADESIVO a
";

$estoque_adesivos = [];
try {
    $stmt_ad = $conn->query($sql_est_adesivos);
    if ($stmt_ad) {
        while ($row_ad = $stmt_ad->fetch(PDO::FETCH_ASSOC)) {
            $estoque_adesivos[$row_ad['nome']] = (int)$row_ad['estoque'];
        }
    }
} catch (Exception $e) {
    error_log("Tabela ADESIVO / ENTRADA_ADESIVO ainda não criada ou erro na consulta: " . $e->getMessage());
}

// Lista oficial dos adesivos do projeto
$opcoes_adesivo_info = [
    ['nome' => 'Sem Adesivo', 'label' => 'Base',        'index' => 0],
    ['nome' => 'Informática', 'label' => 'Informática', 'index' => 1],
    ['nome' => 'Mecânica',    'label' => 'Mecânica',    'index' => 2],
    ['nome' => 'Eletrônica',  'label' => 'Eletrônica',  'index' => 3],
];
=======
include "_header.php";

$conn = conecta();
>>>>>>> main

// Busca todos os dados dos produtos e calcula o estoque atual
$select = $conn->query("
    SELECT 
        p.*, 
        (
            COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = p.id_produto), 0) - 
            COALESCE((
                SELECT SUM(cp.quantidade) 
                FROM COMPRA_PRODUTO cp 
                JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                WHERE cp.fk_produto = p.id_produto AND c.status IN ('reservado', 'entregue')
            ), 0)
        ) AS estoque
    FROM PRODUTO p 
    WHERE p.id_produto IN (28, 29, 33)
");

$produtos = $select->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/produtos.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<script src="<?= $url_ini ?>js/global.js" defer></script>
<script src="<?= $url_ini ?>js/produtos.js" defer></script>

<<<<<<< HEAD
<style>
    /* Estilo visual suplementar para botões de adesivos esgotados */
    .btn-adesivo.adesivo-esgotado {
        opacity: 0.45;
        cursor: not-allowed !important;
        background-color: #e0e0e0 !important;
        color: #888 !important;
        border-color: #ccc !important;
        text-decoration: line-through;
    }
</style>

<main class="pagina-produtos">

    <section class="cabecalho-produtos">

        <div class="titulo-produtos">
            <h1>Nossos Produtos</h1>

            <p>
                Encontre a caderneta perfeita para acompanhar
                seus estudos e sua rotina.
            </p>
=======
<main class="pagina-produtos">

    <section class="cabecalho-produtos">
        <div class="titulo-produtos">
            <h1>Nossos Produtos</h1>
            <p>Encontre a caderneta perfeita para acompanhar seus estudos e sua rotina.</p>
>>>>>>> main
        </div>

        <select id="ordenarProdutos">
            <option value="padrao">Ordenar por</option>
            <option value="menor-preco">Menor preço</option>
            <option value="maior-preco">Maior preço</option>
            <option value="nome">Nome</option>
        </select>
<<<<<<< HEAD

=======
>>>>>>> main
    </section>

    <section class="lista-produtos" aria-label="Produtos">

<<<<<<< HEAD
        <?php
        // Busca os produtos ativos com o cálculo do estoque no PostgreSQL
        $sql_prod = "
            SELECT 
                p.id_produto, 
                p.nome, 
                p.descricao, 
                p.valor_unitario,
                (
                    COALESCE((SELECT SUM(quantidade) FROM ENTRADA WHERE fk_produto = p.id_produto), 0) - 
                    COALESCE((
                        SELECT SUM(cp.quantidade) 
                        FROM COMPRA_PRODUTO cp 
                        JOIN COMPRA c ON cp.fk_compra = c.id_compra 
                        WHERE cp.fk_produto = p.id_produto AND c.status IN ('reservado', 'entregue')
                    ), 0)
                ) AS estoque_atual
            FROM PRODUTO p 
            WHERE (p.excluido IS FALSE OR p.excluido IS NULL)
            ORDER BY p.id_produto ASC
        ";
        $stmt = $conn->query($sql_prod);
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($produtos && count($produtos) > 0) {
            foreach ($produtos as $produto) {
                $id_prod       = $produto['id_produto'];
                $nome          = htmlspecialchars($produto['nome']);
                $descricao     = htmlspecialchars($produto['descricao']);
                $preco         = number_format($produto['valor_unitario'], 2, ',', '.');
                $preco_num     = $produto['valor_unitario'];
                $estoque_atual = (int)$produto['estoque_atual'];
                $esgotado      = ($estoque_atual <= 0);

                // Obtém a lista de imagens do array estático ou atribui imagem padrão
                $imgs_locais = $galeria_fixa[$id_prod] ?? ['img/produtos/produto-padrao.jpg'];

                // Monta a lista completa com $url_ini concatenado
                $lista_imagens = array_map(function ($caminho) use ($url_ini) {
                    return $url_ini . $caminho;
                }, $imgs_locais);

                $img_principal = $lista_imagens[0];
                $str_imagens   = htmlspecialchars(implode(',', $lista_imagens));
        ?>

                <article
                    class="card-produto <?= $esgotado ? 'produto-esgotado' : '' ?>"
                    data-id="<?= $id_prod ?>"
                    data-nome="<?= $nome ?>"
                    data-preco="<?= $preco_num ?>"
                    data-estoque="<?= $estoque_atual ?>"
                    data-imagens="<?= $str_imagens ?>">

                    <div class="imagem-produto">
                        <img src="<?= $img_principal ?>" alt="<?= $nome ?>" class="img-card-principal">

                        <?php if ($esgotado): ?>
                            <span class="badge-esgotado">Esgotado</span>
                        <?php else: ?>
                            <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                        <?php endif; ?>

                        <?php if (count($lista_imagens) > 1): ?>
                            <button type="button" class="seta-card seta-card-esq" aria-label="Imagem anterior">&#10094;</button>
                            <button type="button" class="seta-card seta-card-dir" aria-label="Próxima imagem">&#10095;</button>
                            <div class="indicadores-card">
                                <?php foreach ($lista_imagens as $idx => $img_item): ?>
                                    <span class="dot-card <?= $idx === 0 ? 'ativo' : '' ?>" data-index="<?= $idx ?>"></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="informacoes-produto">
                        <h2><?= $nome ?></h2>

                        <p><?= $descricao ?>.</p>

                        <div class="area-adesivo">
                            <span class="label-adesivo">Adesivo do Curso:</span>
                            <div class="grupo-adesivos">
                                <?php
                                foreach ($opcoes_adesivo_info as $ad):
                                    $nome_ad = $ad['nome'];
                                    // "Sem Adesivo" é ilimitado (999999). Para os outros, verifica no array retornado pelo banco
                                    $qtd_est_ad = ($nome_ad === 'Sem Adesivo') ? 999999 : ($estoque_adesivos[$nome_ad] ?? 0);
                                    $ad_esgotado = ($qtd_est_ad <= 0);
                                ?>
                                    <button
                                        type="button"
                                        class="btn-adesivo <?= $ad['index'] === 0 ? 'ativo' : '' ?> <?= $ad_esgotado ? 'adesivo-esgotado' : '' ?>"
                                        data-adesivo="<?= htmlspecialchars($nome_ad) ?>"
                                        data-index="<?= $ad['index'] ?>"
                                        data-estoque="<?= $qtd_est_ad ?>"
                                        <?= $ad_esgotado ? 'disabled title="Adesivo esgotado em estoque"' : '' ?>>
                                        <?= htmlspecialchars($ad['label']) ?><?= $ad_esgotado ? ' (Esgotado)' : '' ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="rodape-produto">
                            <strong>R$ <?= $preco ?></strong>

                            <div class="acoes-produto">
                                <?php if ($esgotado): ?>
                                    <button class="btn-comprar esgotado" disabled>Indisponível</button>
                                    <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                                <?php else: ?>
                                    <a
                                        href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id_prod ?>&adesivo=Sem+Adesivo"
                                        class="btn-comprar">
                                        COMPRAR
                                    </a>

                                    <a
                                        href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id_prod ?>&adesivo=Sem+Adesivo"
                                        class="btn-carrinho"
                                        aria-label="Adicionar <?= $nome ?> ao carrinho">
                                        +
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </article>

            <?php
            }
        } else {
            // Fallback para testes caso a tabela no banco esteja vazia
            $img_fb1 = $url_ini . "img/produtos/preto.webp";
            $img_fb2 = $url_ini . "img/produtos/inf-preto.webp";
            ?>
            <article class="card-produto" data-nome="Informática" data-preco="15" data-imagens="<?= $img_fb1 ?>,<?= $img_fb2 ?>">
                <div class="imagem-produto">
                    <img src="<?= $img_fb1 ?>" alt="Informática" class="img-card-principal">
                    <span class="badge-estoque">10 em estoque</span>
                    <button type="button" class="seta-card seta-card-esq">&#10094;</button>
                    <button type="button" class="seta-card seta-card-dir">&#10095;</button>
                    <div class="indicadores-card">
                        <span class="dot-card ativo" data-index="0"></span>
                        <span class="dot-card" data-index="1"></span>
                    </div>
                </div>
                <div class="informacoes-produto">
                    <h2>Informática</h2>
                    <p>Caderneta do curso de Informática.</p>
                    <div class="rodape-produto">
                        <strong>R$ 15,00</strong>
                        <div class="acoes-produto">
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=1&adesivo=Sem+Adesivo" class="btn-comprar">COMPRAR</a>
                            <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=1&adesivo=Sem+Adesivo" class="btn-carrinho">+</a>
=======
        <?php foreach ($produtos as $p): ?>
            <?php 
                $id            = $p['id_produto'];
                $nome          = $p['nome'] ?? $p['nome_produto'] ?? 'Produto';
                $descricao     = $p['descricao'] ?? '';
                $imagem        = $p['imagem'] ?? 'padrao.webp';
                $slug          = $p['slug'] ?? strtolower(str_replace(' ', '-', $nome));
                $preco         = $p['valor_unitario'];
                $estoque_atual = $p['estoque'];
                $esgotado      = $estoque_atual <= 0;
            ?>
            <article class="card-produto" data-id="<?= $id ?>" data-produto="<?= $slug ?>" data-nome="<?= htmlspecialchars($nome) ?>" data-preco="<?= number_format($preco, 2, '.', '') ?>">
                <div class="imagem-produto">
                    <?php if ($esgotado): ?>
                        <span class="badge-esgotado">Esgotado</span>
                    <?php else: ?>
                        <span class="badge-estoque"><?= $estoque_atual ?> em estoque</span>
                    <?php endif; ?>

                    <button type="button" class="seta-card seta-esquerda" aria-label="Foto anterior">❮</button>
                    <img src="<?= $url_ini ?><?= $imagem ?>" alt="<?= htmlspecialchars($nome) ?>">
                    <button type="button" class="seta-card seta-direita" aria-label="Próxima foto">❯</button>
                </div>

                <div class="informacoes-produto">
                    <h2><?= htmlspecialchars($nome) ?></h2>
                    <p><?= htmlspecialchars($descricao) ?></p>

                    <div class="rodape-produto">
                        <strong>R$ <?= number_format($preco, 2, ',', '.') ?></strong>
                        <div class="acoes-produto">
                            <?php if ($esgotado): ?>
                                <button class="btn-comprar esgotado" disabled>Indisponível</button>
                                <button class="btn-carrinho esgotado" disabled title="Produto Esgotado">✕</button>
                            <?php else: ?>
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>" class="btn-comprar">COMPRAR</a>
                                <a href="<?= $url_ini ?>carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>" class="btn-carrinho" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">+</a>
                            <?php endif; ?>
>>>>>>> main
                        </div>
                    </div>
                </div>
            </article>
<<<<<<< HEAD
        <?php } ?>
=======
        <?php endforeach; ?>
>>>>>>> main

    </section>

</main>
<<<<<<< HEAD

<div class="modal-produto" id="modalProduto">
    <button class="modal-fechar" id="modalFechar" aria-label="Fechar">&times;</button>
    <button class="modal-seta modal-esquerda" id="modalAnterior" aria-label="Imagem anterior">&#10094;</button>
    <div class="modal-conteudo">
        <img src="" alt="" id="imagemModal" class="imagem-modal">
    </div>
    <button class="modal-seta modal-direita" id="modalProxima" aria-label="Próxima imagem">&#10095;</button>
</div>
=======
>>>>>>> main

<?php include "_rodape.php"; ?>