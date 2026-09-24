<?php

include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: usuarios.php");
    exit;
}

$conn = conecta();

$varSQL = "INSERT INTO usuario
(nome, email, telefone, senha, imagem, admin, excluido)
VALUES
(:nome, :email, :telefone, :senha, :admin, false)";

$insert = $conn->prepare($varSQL);
$insert->bindValue(':nome', $_POST['nome']);
$insert->bindValue(':email', $_POST['email']);
$insert->bindValue(':telefone', $_POST['telefone']);
$insert->bindValue(':senha', password_hash($_POST['senha'], PASSWORD_DEFAULT));
$insert->bindValue(':admin', isset($_POST['admin']) ? true : false, PDO::PARAM_BOOL);


if ( $insert->execute() ) {
    header("Location: usuarios.php");
    exit;
}  else {
    echo "Erro ao cadastrar usuario !";
} 

    

?>