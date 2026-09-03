<?php
   include "util.php";
   include "_cabecalho.php";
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
      $select = prepare($conn,"select nome,senha from usuarios where email=':email'");
      $select->bindParam(':email',$email);
      $select->open;
      $linha = $select->fetch();
      
      if (!$linha) {

         $token = $linha['senha'];

         $html="<h4>Redefinir sua senha</h4>
                Clique no link para redefinir sua senha:<br>".
                $_SESSION['sessaoSite'].
                "/redefinir.php?token=$token";
         
         $_SESSION['sessaoToken'] = $token;
         $_SESSION[$token]        = $email;

         if ( EnviaEmail ( $email, 'Recupere a sua senha do ecommerce', $html, 
                           $pUsuario, $pSenha, $pSMTP ) ) {
              echo "<b>Email enviado com sucesso</b> (verifique sua caixa de spam se nao encontrar)";
         }   
      } 

    }
  include "_rodape.php";
?>