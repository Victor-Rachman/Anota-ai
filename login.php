<?php include "_header.php"; ?>
<?php
  $mensagem = "";

  //faz login
  if($_POST)
  {
    fecha_sessao();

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
      salva_sessao($id, $paramNome, $paramAdmim);
      
      echo "<script>window.location.href = '" . $url_ini . "index.php';</script>";
      exit;
    }
  }
?>

    <link rel="stylesheet" href="<?= $url_ini ?>css/login.css" />
    <link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">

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
            <input type="email" id="email" name="email" placeholder="seu@email.com" required/>
          </div>

          <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="password" placeholder="••••••••" required />
          </div>

          <div class="form-opcoes">
            <a href="<?= $url_ini ?>esqueci.php" class="esqueci-senha">Esqueceu a senha?</a>
          </div>

          <button type="submit" class="btn-entrar">Entrar</button>
        </form>

        <div class="login-rodape">
          <p>
            <?php echo $mensagem . '<br>'; ?>
            Ainda não tem uma conta? <a href="<?= $url_ini ?>cadastro.php">Cadastre-se</a>
          </p>
        </div>
      </div>
    </main>

    <!-- BOTÃO FLUTUANTE -->
    <a href="#topo" id="btnVoltarTopo">↑</a>

<?php include "_rodape.php"; ?>