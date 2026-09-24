<?php

include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: entradas.php");
    exit;
}

$conn = conecta();
$caminhoImagem = salvaUpload($_POST['nome'], "imagens/produtos", $_FILES, 'imagem');

$varSQL = "INSERT INTO produto
(nome, descricao, valor_unitario, imagem)
VALUES
(:nome, :descricao, :valor_unitario, :imagem)";
$insert = $conn->prepare($varSQL);
$insert->bindValue(':nome', $_POST['nome']);
$insert->bindValue(':descricao', $_POST['descricao']);
$insert->bindValue(':valor_unitario', $_POST['valor_unitario']);
$insert->bindValue(':imagem', $caminhoImagem ?? '');


if ( $insert->execute() ) {
    header("Location: produtos.php");
    exit;
}  else {
    echo "Erro ao cadastrar produto !";
} 

    

?>