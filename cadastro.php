<?php 
  include "_header.php"; 

  $mensagem = "";

  // Faz cadastro
  if($_POST)
  {
    $id = -1;
    $paramLogin = $_POST['email'];
    $paramSenha = $_POST['password'];
    $paramTel = $_POST['telefone'];
    $paramConfirmaSenha = $_POST['confirm_password'];
    $paramNome = $_POST['nome'];
    $paramFoto = '';
    $paramAdmin = false;

    if($paramConfirmaSenha == $paramSenha)
    {
      $senhaHash = password_hash($paramSenha, PASSWORD_DEFAULT);
      $id = cadastra($paramLogin, $senhaHash, $paramTel, $paramNome, $paramFoto);
      if($id > 0)
      {
        fecha_sessao();
        salva_sessao($id, $paramNome, $paramAdmin);
        $titulo = "Cadastro Anota ai";
        $texto = "
          <h2>Cadastro Realizado com Sucesso!</h2>
          <p>Olá, " . htmlspecialchars($paramNome) . "! <br>
          Sua conta foi criada com sucesso na <strong>Anota ai</strong>. <br>
          Agora você já pode acessar o sistema com o seu e-mail e senha.</p>
          <br>
          <small>Anota ai - Todos os direitos reservados.</small>";
        
        EnviaEmail($titulo, $texto, $paramLogin);
        echo "<script>window.location.href = '" . $url_ini . "index.php';</script>";
        exit;
      }
    }
    $mensagem = "Erro ao cadastrar";
  }
?>

    <link rel="stylesheet" href="<?= $url_ini ?>css/login.css" />
    <link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
    
    <!-- CONTEÚDO PRINCIPAL (LOGIN) -->
    <main>
      <div class="login-card">
        <div class="login-cabecalho">
          <h1>Cadastre sua Conta</h1>
          <p>Insira seus dados para continuar</p>
        </div>

        <form id="formCadastro" method="POST" action="">
          
            <div class="form-grupo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="seu nome" required>
            </div>
          
            <div class="form-grupo">
              <label for="telefone">Telefone</label>
              <input 
                  type="tel" 
                  id="telefone" 
                  name="telefone" 
                  placeholder="(14) 99919-1991" 
                  pattern="\([1-9]{2}\) 9[0-9]{4}-[0-9]{4}" 
                  title="Digite um telefone válido no formato (XX) XXXXX-XXXX"
                  maxlength="15" 
              >
            </div>
          
            <div class="form-grupo">
              <label for="email">E-mail</label>
              <input type="email" id="email" name="email" placeholder="seu@email.com" required/>
            </div>

          <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="password" placeholder="••••••••" required/>
          </div>

          <div class="form-grupo">
            <label for="confirm_senha">Confirme sua senha</label>
            <input type="password" id="confirm_senha" name="confirm_password" placeholder="••••••••" required> 
          </div>

          <button type="submit" id="btn-submit" class="btn-entrar">Finalizar cadastro</button>
        </form>

        <div class="login-rodape">
          <p>
            <?= $mensagem ?>
          </p>
        </div>
      </div>
    </main>

    <!-- BOTÃO FLUTUANTE -->
    <a href="#topo" id="btnVoltarTopo">↑</a>

  <script>
    const form = document.getElementById("formCadastro");
    const botao = document.getElementById("btn-submit");

    form.addEventListener("submit", () => {
      // O setTimeout garante que o navegador dispara o POST antes do botão ser travado
      setTimeout(() => {
        botao.disabled = true;
        botao.innerText = 'Cadastrando, aguarde...';
      }, 10);
    });
  </script>

<?php include "_rodape.php"; ?>