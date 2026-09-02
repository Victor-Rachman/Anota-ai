<?php

session_start();
include 'model.php';
$mensagem = '';


 if(!empty($_POST))
  {
    session_unset();
    $email = $_POST['email'];
    $password = $_POST['password'];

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
      $_SESSION['id'] = $usuario['id_usuario'];
      $_SESSION['usuario_nome'] = $usuario['nome'];
      $_SESSION['logado'] = true;
      $mensagem = "Bem-vindo de volta, " . $usuario['nome'] . "!";
    }
  }else if(isset($_SESSION['logado']))
  {
    $conn = conecta();
    $sql = "SELECT * FROM usuario WHERE id_usuario = :id";
    $select = $conn->prepare($sql);
    $select->bindParam(':id', $id_usuario);
    $select->execute();

    $usuario = $select->fetch();

    if ($usuario) {
        $_SESSION['id'] = $usuario['id_usuario'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['logado'] = true;
        $mensagem = "Bem-vindo de volta, " . $usuario['nome'] . "!";
    }
  }

?>

<!doctype html>
<html lang="pt-BR">
  <head>
    <link rel="stylesheet" href="css/login.css" />
  </head>
  <body>
    <?php include "_header.php"?>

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

    <!-- BOTÃO FLUTUANTE -->
    <a href="#topo" id="btnVoltarTopo">↑</a>

    <?php include "_rodape.php"?>


  </body>
</html>
