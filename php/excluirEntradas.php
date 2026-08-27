<?php
    include ("model.php");
    $conn = conecta();
    $id = (int)$_GET['id'];
    $varSQL = "UPDATE entrada SET excluido = true, data_exclusao = NOW() WHERE id_entrada = :id";
    $delete = $conn->prepare($varSQL);
    $delete->bindValue(':id', $id, PDO::PARAM_INT);
    $delete->execute();

    header("Location: entradas.php");
    exit;
?>