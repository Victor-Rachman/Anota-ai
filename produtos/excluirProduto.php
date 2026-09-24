<?php
    include "../model.php";
    SaiSeHacker();

    $conn = conecta();
    $id = (int)$_GET['id'];
    $varSQL = "UPDATE produto SET excluido = true, data_exclusao = NOW() WHERE id_produto = :id";
    $delete = $conn->prepare($varSQL);
    $delete->bindValue(':id', $id, PDO::PARAM_INT);
    $delete->execute();

    header("Location: produtos.php");    
    exit;
?>