<?php
    include ("model.php");
    $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");
    $id = (int)$_GET['id'];
    $varSQL = "UPDATE produto SET excluido = true, data_exclusao = NOW() WHERE id_produto = :id";
    $delete = $conn->prepare($varSQL);
    $delete->bindValue(':id', $id, PDO::PARAM_INT);
    $delete->execute();

    header("Location: produtos.php");    
?>