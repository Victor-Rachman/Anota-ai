<?php

include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: " . $url_ini . "usuarios/usuarios.php");
    exit;
}

$caminhoBanco = "";

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $arquivo = $_FILES['imagem'];
    if ($arquivo['size'] <= 2 * 1024 * 1024) {
        $info = @getimagesize($arquivo['tmp_name']);
        if ($info !== false) {
            $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (isset($tipos[$info['mime']])) {
                $pasta = "../img/perfis/";
                if (!is_dir($pasta)) { mkdir($pasta, 0775, true); }
                $nomeArquivo = 'usuario_' . time() . '_' . uniqid() . '.' . $tipos[$info['mime']];
                if (move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeArquivo)) {
                    $caminhoBanco = 'img/perfis/' . $nomeArquivo;
                }
            }
        }
    }
}

if($_POST)
  {
    $id = -1;
    $paramLogin = $_POST['email'];
    $paramSenha = $_POST['password'];
    $paramTel = $_POST['telefone'];
    $paramConfirmaSenha = $_POST['confirm_password'];
    $paramNome = $_POST['nome'];
    $paramFoto = '';

    if($paramConfirmaSenha == $paramSenha)
    {
      $senhaHash = password_hash($paramSenha, PASSWORD_DEFAULT);
      $id = cadastra($paramLogin, $senhaHash, $paramTel, $paramNome, $paramFoto);
      if($id > 0)
      {
        $_SESSION['id'] = $id;
        $_SESSION['nome'] = $paramNome;
        echo "<script>window.location.href = '" . $url_ini . "index.php';</script>";
        exit;
      }
    }
    echo "Erro ao cadastrar";
  }

?>