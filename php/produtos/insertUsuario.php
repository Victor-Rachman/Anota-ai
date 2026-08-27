<?php

include "../model.php";

if (empty($_POST)) {
    header("Location: entradas.php");
    exit;
}

$conn = conecta();
$caminhoImagem = salvaUpload($_POST['nome'], "imagens/usuarios", $_FILES, 'imagem');

$varSQL = "INSERT INTO usuario
(nome, email, senha, telefone, imagem)
VALUES
(:nome, :email, :senha, :telefone, :imagem)";

$insert = $conn->prepare($varSQL);
$insert->bindValue(':nome', $_POST['nome']);
$insert->bindValue(':email', $_POST['email']);
$insert->bindValue(':senha', $_POST['senha']);
$insert->bindValue(':telefone', $_POST['telefone']);

$insert->bindValue(':imagem', $caminhoImagem ?? '');


if ( $insert->execute() ) {
    header("Location: usuarios.php");
    exit;  
} else echo "Erro ao cadastrar usuário !";

?>