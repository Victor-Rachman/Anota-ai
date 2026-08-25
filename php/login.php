<?php

session_start();
include 'model.php';
$mensagem = '';

  if(isset($_COOKIE['lembrar_usuario']))
  {

    $id_usuario = $_COOKIE['lembrar_usuario'];

    $conn = conecta();
    $sql = "SELECT * FROM usuario WHERE id = :id";
    $select = $conn->prepare($sql);
    $select->bindParam(':id', $id_usuario);
    $select->execute();

    $usuario = $select->fetch();

    if ($usuario) {
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $mensagem = "Bem-vindo de volta, " . $usuario['nome'] . "!";
    }
  }

  if(!empty($_POST))
  {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $lembrar = isset($_POST['lembrar']);

    $conn = conecta();

    $sql = "SELECT * FROM usuario WHERE email = :email AND senha = :password";
    $select = $conn->prepare($sql);
    $select->bindParam(':email', $email);
    $select->bindParam(':password', $password);
    $select->execute();

    $usuario = $select->fetch();

    if($usuario == null)
      $mensagem = 'Dados inválidos';
    else
    {
      $_SESSION['usuario_nome'] = $usuario['nome'];
      $mensagem = "Bem-vindo de volta, " . $usuario['nome'] . "!";
      if($lembrar)
        setcookie("lembrar_usuario", $usuario['id'], time() + (30*24*60*60), "/");
    }
  }

?>

<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="css/global.css" />
    <link rel="stylesheet" href="css/login.css" />
  </head>
  <body>
    <!-- CABEÇALHO -->
    <header id="topo">
      <div class="logo">
        <a href="index.html">
          <img src="img/logo-oficial.jpg" alt="Logo da Anota Aí" />
        </a>
      </div>

      <form class="busca" role="search">
        <div class="campo-busca-wrapper">
          <svg
            class="icone-busca"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.2"
          >
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
          <input
            type="search"
            id="campo-busca"
            name="busca"
            placeholder="Buscar cadernetas, cursos..."
          />
        </div>
      </form>

      <div class="acessos">
        <a href="login.html" class="link-login">
          <span class="saudacao">Olá, seja bem-vindo!</span>
          <span class="destaque-login">Entrar / Cadastrar</span>
        </a>

        <div class="icones-usuario">
          <a
            href="conta.html"
            class="btn-icone-header"
            title="Minha Conta"
            aria-label="Minha Conta"
          >
            <svg
              class="icone-header"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
              <circle cx="12" cy="7" r="4" />
            </svg>
          </a>

          <a
            href="carrinho.html"
            class="btn-icone-header"
            title="Meu Carrinho"
            aria-label="Meu Carrinho"
          >
            <svg
              class="icone-header"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <circle cx="9" cy="21" r="1" />
              <circle cx="20" cy="21" r="1" />
              <path
                d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
              />
            </svg>
          </a>
        </div>
      </div>
    </header>
    <nav class="menu-principal" aria-label="Menu principal">
      <ul>
        <li>
          <a href="index.html" class="ativo">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
              <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            <span class="texto-menu">Início</span>
          </a>
        </li>
        <li>
          <a href="produtos.html">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <path
                d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"
              />
              <line x1="7" y1="7" x2="7.01" y2="7" />
            </svg>
            <span class="texto-menu">Produtos</span>
          </a>
        </li>
        <li>
          <a href="carrinho.html">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <circle cx="9" cy="21" r="1" />
              <circle cx="20" cy="21" r="1" />
              <path
                d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"
              />
            </svg>
            <span class="texto-menu">Carrinho</span>
          </a>
        </li>
        <li>
          <a href="sobre.html">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <circle cx="12" cy="12" r="10" />
              <line x1="12" y1="16" x2="12" y2="12" />
              <line x1="12" y1="8" x2="12.01" y2="8" />
            </svg>
            <span class="texto-menu">Sobre nós</span>
          </a>
        </li>
        <li>
          <a href="missao.html">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <circle cx="12" cy="12" r="10" />
              <circle cx="12" cy="12" r="6" />
              <circle cx="12" cy="12" r="2" />
            </svg>
            <span class="texto-menu">Missão e Valores</span>
          </a>
        </li>
        <li>
          <a href="contato.html">
            <svg
              class="icone-menu"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
            >
              <path
                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
              />
              <polyline points="22,6 12,13 2,6" />
            </svg>
            <span class="texto-menu">Contato</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- CONTEÚDO PRINCIPAL (LOGIN) -->
    <main>
      <div class="login-card">
        <div class="login-cabecalho">
          <h1>Acesse sua Conta</h1>
          <p>Insira seus dados para continuar</p>
        </div>

        <form method="POST" action="">
          <div class="form-grupo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="seu@email.com" />
          </div>

          <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="password" placeholder="••••••••" />
          </div>

          <div class="form-opcoes">
            <label class="lembrar-me">
              <input type="checkbox" name="lembrar" value="1" />
              <span>Lembrar de mim</span>
            </label>
            <a href="#" class="esqueci-senha">Esqueceu a senha?</a>
          </div>

          <button type="submit" class="btn-entrar">Entrar</button>
        </form>
        
       <?php echo $mensagem; ?>

        <div class="login-rodape">
          <p>
            Ainda não tem uma conta? <a href="cadastro.html">Cadastre-se</a>
          </p>
        </div>
      </div>
    </main>

    <!-- RODAPÉ -->
    <footer>
      <div class="footer-container">
        <div class="footer-coluna">
          <h2>Institucional</h2>
          <a href="#">Sobre Nós</a>
          <a href="#">Carreiras</a>
        </div>
        <div class="footer-coluna">
          <h2>Ajuda</h2>
          <a href="#">Trocas e Devoluções</a>
          <a href="#">FAQ</a>
        </div>
        <div class="footer-coluna">
          <h2>Atendimento</h2>
          <a href="#">Fale Conosco</a>
          <a href="#">WhatsApp</a>
        </div>
        <div class="footer-coluna">
          <h2>Políticas</h2>
          <a href="#">Privacidade</a>
          <a href="#">Termos de Uso</a>
        </div>
      </div>

      <div class="voltar-topo">
        <a href="#topo">Voltar ao topo ↑</a>
      </div>

      <div class="fim">
        <p>&copy; 2026 Sua Loja. Todos os direitos reservados.</p>
      </div>
    </footer>

    <!-- BOTÃO FLUTUANTE -->
    <a href="#topo" id="btnVoltarTopo">↑</a>
  </body>
</html>
