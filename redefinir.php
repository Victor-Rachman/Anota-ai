<?php 
  include "_header.php";
?>

<?php
  if(isset($_SESSION['tempo']) && $_SESSION['tempo'] + (15*60) < time())
  {
     $mensagem = "Tente novamente, tempo limite ultrapassado";
     $_SESSION = [];
  }else if ( $_POST ) {

       $conn = conecta();

       $senha1 = $_POST['senha1'];
       $senha2 = $_POST['senha2'];

       $mensagem = "";
       
       // recupera o email salvo como var sessao em esqueci.php       
          $token = $_GET['token'] ?? '';       
          $email = $_SESSION[$token] ?? null;
          unset($_SESSION['token']);
          unset($_SESSION[$token]);

       // obtem a senha
       $select = $conn->prepare("SELECT senha FROM usuario WHERE email=:email");
       $select->bindParam(':email', $email);
       $select->execute();
       $linha = $select->fetch();  
       $senhaCripto = "";
       if($linha)
       {
          $senhaCripto = $linha['senha'];
       }
        
       
       // confere se o token é VERDADEIRO
       if ( $senhaCripto != $token ) {
            $mensagem = "Token invalido!!";
            exit;
       }
    
       // se o preenchimento da nova senha esta correto
       // atualiza a senha do usuario !!!
       if ( $senha1 == $senha2 ) {
            $novaSenhaCripto = password_hash($senha1, PASSWORD_DEFAULT);         
            $update = $conn->prepare("UPDATE usuario 
                                   SET senha=:senha
                                WHERE email=:email ");
           $update->bindParam(':senha', $novaSenhaCripto);
           $update->bindParam(':email', $email);
           $update->execute();
            $mensagem = "Senha alterada com sucesso";
       } else {
            $mensagem = "Senhas diferentes, tente novamente";
       }

       echo "<br><br><a href='" . $url_ini . "index.php'>Voltar</a>"; 
  }
?>

<?php if($mensagem == "") :?>
<main>
     <h3>Redefinir a senha</h3>
     <form action='' method='post'>  
          Senha<br>
          <input type='password' name='senha1'><br>
          Redigite a senha<br>
          <input type='password' name='senha2'><br>    
          <input type='submit' value='Alterar'>
     </form>
</main>

<?php else: ?>
 <p> <main><?= $mensagem ?> </main></p>

<?php endif; ?>


<?php
  include "_rodape.php";       
?>