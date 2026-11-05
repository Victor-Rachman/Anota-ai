<?php
   include "_header.php";
?>


  <?php
  
    $mensagem = "";
    if ( $_POST ) {
        //pega o email do usuario e senha pra fazer token     
         $conn = conecta();
      $email = $_POST['email'];
      $select = $conn->prepare("SELECT nome, senha FROM usuario WHERE email=:email AND excluido = FALSE");
      $select->bindParam(':email', $email);
      $select->execute();
      $linha = $select->fetch();

      //verifica se o usuario existe e manda um email
      if ($linha) {
         $token = $linha['senha'];

         $linkCompleto = "https://eq.projetoscti.com.br/loja5a/redefinir.php?token=" . urlencode($token);

         $corpoEmail = "
            <h2>Redefinição de Senha</h2>
            <p>Olá, " . htmlspecialchars($linha['nome']) . "!</p>
            <p>Recebemos uma solicitação para redefinir sua senha na Anota ai.</p>
            <p>Clique no link abaixo para criar uma nova senha:</p>
            <p><a href='" . $linkCompleto . "'>" . $linkCompleto . "</a></p>
            <br>
            <small>Se você não solicitou esta alteração, ignore este e-mail.</small>
         ";
        $titulo = "Redefinição de senha Anota ai";
         try{
          EnviaEmail($titulo, $corpoEmail, $email);
          $mensagem = "O e-mail foi enviado com sucesso!";
         }catch(Exception $e){
          $mensagem = "Não foi possivel enviar o email";
         }
         
         $_SESSION['tempo'] = time();
         $_SESSION['sessaoToken'] = $token; //uma sessao com o token
         $_SESSION[$token] = $email; //uma sessao com o email, pra obter precisa do token (rash da senha)
      }else{
        $mensagem = "Email não cadastrado";
      }

    }


?>

<main>
    <?php if ($mensagem == ""): ?> //se nao ha msg, logo faca o formulario

        <form action="" method="post" class="form-recuperar">

            <h1>Recuperar senha</h1>

            <p class="subtitulo-recuperar">
                Informe seu e-mail para receber o link de redefinição.
            </p>

            <div class="campo-recuperar">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="seu@email.com"
                    required
                >
            </div>

            <input type="submit" value="Enviar link de recuperação">

        </form>

    <?php else: ?> //se a msg, mostre-a

        <div class="mensagem-recuperar">
            <?= htmlspecialchars($mensagem) ?>
        </div>

    <?php endif; ?>
</main>




