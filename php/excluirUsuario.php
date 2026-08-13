<?php
    include ("model.php");
    $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");
    $id = (int)$_GET['id'];
    $varSQL ="UPDATE usuario SET excluido = true, data_exclusao = NOW() WHERE id_usuario = :id";
    $delete = $conn->prepare($varSQL);
    $delete->bindParam(':id', $id);
    $delete->execute();

    header("Location: usuarios.php");    
?>