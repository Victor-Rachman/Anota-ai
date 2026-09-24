<?php
    include "../model.php";
    SaiSeHacker();

    $conn = conecta();
    $id = (int)$_GET['id'];
    $varSQL ="UPDATE usuario SET excluido = true, data_exclusao = NOW() WHERE id_usuario = :id";
    $delete = $conn->prepare($varSQL);
    $delete->bindParam(':id', $id);
    $delete->execute();

    header("Location: usuarios.php");   
    exit; 
?>