<?php
    //model pra todas as paginas
    include 'model.php';

    //verifica se esta logado e pega o nome pra botar no cabecalho aaa
    $logado = isset($_SESSION['nome']);
    $nome = $_SESSION['nome'] ?? 'Entrar / Cadastrar';
    $hrefDoidao = '';

    if (!$logado) {
        $hrefDoidao = $url_ini . 'login.php';
    }

    $fotoPerfil = '';

    if ($logado && isset($_SESSION['id'])) {

        $connHeader = conecta();

        $sqlFoto = "SELECT imagem
                    FROM usuario
                    WHERE id_usuario = :id
                    AND NOT excluido";

        $stmtFoto = $connHeader->prepare($sqlFoto);
        $stmtFoto->bindParam(':id', $_SESSION['id']);
        $stmtFoto->execute();

        $dadosFoto = $stmtFoto->fetch(PDO::FETCH_ASSOC);

        if ($dadosFoto && !empty($dadosFoto['imagem'])) {
            $fotoPerfil = $dadosFoto['imagem'];
        }

    }

    //Verifica a pagina atual para destacar no menu lateral
    $pagina_atual = basename($_SERVER['PHP_SELF']);

    function estaAtivo($nomePagina, $paginaAtual) {
        return $paginaAtual === $nomePagina ? 'ativo' : '';
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anota Aí</title>
    <link rel="stylesheet" href="<?= $url_ini ?>css/global.css">
    <script src="<?= $url_ini ?>js/global.js" defer></script>
</head>
<base href="<?= $url_ini ?>">
<body>
<!--Cabeçalho de Busca-->
    <header id="topo">
    <div class="logo">
        <a href="<?= $url_ini ?>index.php">
            <img src="<?= $url_ini ?>img/logo-oficial.jpg" alt="Logo da Anota Aí">
        </a>
    </div>

    <form class="busca" role="search">
        <div class="campo-busca-wrapper">
            <svg class="icone-busca" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="search" id="campo-busca" name="busca" placeholder="Buscar cadernetas, cursos...">
        </div>
    </form>

    <div class="acessos">
        <a href="<?= $hrefDoidao ?>" class="link-login">
            <span class="saudacao">Olá, seja bem-vindo!</span>
            <span class="destaque-login"><?=  $nome ?></span>
        </a>

        <div class="icones-usuario">

    <?php if ($logado): ?>
        <a href="<?= $url_ini ?>logout.php" class="btn-icone-header" title="Sair da conta" aria-label="Sair da conta">
            <svg class="icone-header" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                <path d="M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5"/>
                <path d="M14 8l4 4-4 4"/>
                <path d="M18 12H8"/>
            </svg>
        </a>
    <?php endif; ?>

    <a href="<?= $url_ini ?>conta.php" class="btn-icone-header" title="Meu Perfil" aria-label="Meu Perfil">

    <?php if (!empty($fotoPerfil)): ?>

        <img
            src="<?= htmlspecialchars($fotoPerfil) ?>"
            alt="Foto de perfil"
            class="foto-header"
        >

    <?php else: ?>

        <svg class="icone-header" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
        </svg>

    <?php endif; ?>

</a>

    <a href="<?= $url_ini ?>carrinho.php" class="btn-icone-header" title="Meu Carrinho" aria-label="Meu Carrinho">
        <svg class="icone-header" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
    </a>

</div>
    </div>
</header>

<!-- Menu Lateral -->
    <nav class="menu-principal" aria-label="Menu principal">
    <ul>
        <li>
            <a href="<?= $url_ini ?>index.php" class="<?= estaAtivo('index.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span class="texto-menu">Início</span>
            </a>
        </li>
        <li>
            <a href="<?= $url_ini ?>produtos.php" class="<?= estaAtivo('produtos.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                <span class="texto-menu">Produtos</span>
            </a>
        </li>
        <li>
            <a href="<?= $url_ini ?>carrinho.php" class="<?= estaAtivo('carrinho.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span class="texto-menu">Carrinho</span>
            </a>
        </li>
        <li>
            <a href="<?= $url_ini ?>sobre.php" class="<?= estaAtivo('sobre.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span class="texto-menu">Sobre nós</span>
            </a>
        </li>
        <li>
            <a href="<?= $url_ini ?>missao.php" class="<?= estaAtivo('missao.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <span class="texto-menu">Missão e Valores</span>
            </a>
        </li>
        <li>
            <a href="<?= $url_ini ?>contato.php" class="<?= estaAtivo('contato.php', $pagina_atual) ?>">
                <svg class="icone-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span class="texto-menu">Contato</span>
            </a>
        </li>
    </ul>
</nav>