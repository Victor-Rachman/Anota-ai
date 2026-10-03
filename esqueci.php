<?php
   include "_header.php";
?>


  <?php
  
    $mensagem = "";
    if ( $_POST ) {
      $conn = conecta();
      $email = $_POST['email'];
      $select = $conn->prepare("SELECT nome, senha FROM usuario WHERE email=:email AND excluido = FALSE");
      $select->bindParam(':email', $email);
      $select->execute();
      $linha = $select->fetch();

      if ($linha) {

         $token = $linha['senha'];

         //$mensagem = "<a href=\"" . $url_ini . "redefinir.php?token=" . $token. "\">Redefinir Senha</a>";
         
         $_SESSION['sessaoToken'] = $token; //uma sessao com o token
         $_SESSION[$token] = $email; //uma sessao com o email, pra obter precisa do token (rash da senha)
      }else{
        $mensagem = "Email não cadastrado";
      }

    }


?>

<main>
      <form action='' method='post'>
      Enviar recuperação da senha para<br>
      <input type='email' name='email'>
      <input type='submit' value='Enviar'>
  </form>
  <p><?= $mensagem ?></p>
</main>

<?php
  include "_rodape.php";
?>