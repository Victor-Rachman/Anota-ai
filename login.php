<?php include "_header.php"; ?>
<?php
  $mensagem = "";

  //faz login
  if($_POST)
  {
    $id = -1;
    $paramLogin = $_POST['email'];
    $paramSenha = $_POST['password'];
    $paramNome = '';
    $paramFoto = '';
    $paramAdmim = false;

    $autenticado = ValidaLogin($id, $paramLogin, $paramSenha, $paramNome, $paramFoto, $paramAdmim);
    if(!$autenticado)
    {
      $mensagem = "Dados incorretos";
    }else
    {
      //salva numa session o id e o nome
      $_SESSON['id'] = $id;
      $_SESSION['nome'] = $paramNome;
      header("Location: " . $_SERVER['PHP_SELF']);
      exit;
    }
    
  }
  

?>

  <link rel="stylesheet" href="css/login.css" />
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

    <?php include "_rodape.php"; ?>

