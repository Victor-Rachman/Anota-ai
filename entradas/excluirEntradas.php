<?php
    include "../model.php";
    SaiSeHacker();

    $conn = conecta();
    $id = (int)$_GET['id'];
    $varSQL = "DELETE FROM entrada WHERE id_entrada = :id ";
    $delete = $conn->prepare($varSQL);
    $delete->bindValue(':id', $id, PDO::PARAM_INT);
    $delete->execute();

    header("Location: entradas.php");
    exit;
?>