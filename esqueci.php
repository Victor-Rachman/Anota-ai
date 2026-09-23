<?php
   include "_header.php";
?>
  <form action='' method='post'>
      Enviar recuperação da senha para<br>
      <input type='email' name='email'>
      <input type='submit' value='Enviar'>
  </form>

  <?php
    if ( $_POST ) {
      $conn = conecta();
      $email = $_POST['email'];
      $select = $conn->prepare("SELECT nome,senha FROM usuario WHERE email=:email");
      $select->bindParam(':email',$email);
      $select->execute();
      $linha = $select->fetch();
      
      if ($linha) {

         $token = $linha['senha'];
         $tokenUrl = urlencode($token); // Evita que caracteres do token quebrem a URL
         $host = $_SERVER['HTTP_HOST'];  // Pega o domínio do servidor automaticamente

         $html="<h4>Redefinir sua senha</h4>
                Clique no link para redefinir sua senha:<br>
                http://$host/redefinir.php?token=$tokenUrl";
         
         $_SESSION['sessaoToken'] = $token;
         $_SESSION[$token]        = $email;

         if ( EnviaEmail ( $email, 'Recupere a sua senha do ecommerce', $html ) ) {
              echo "<b>Email enviado com sucesso</b> (verifique sua caixa de spam se nao encontrar)";
         }   
      } 

    }
  include "_rodape.php";
?>