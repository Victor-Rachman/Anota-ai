<?php
    include ("model.php");
    $conn = conecta();

    $id = (int)$_GET['id'];
    $varSQL = "UPDATE entrada SET id_produto = :id_produto, quantidade = :quantidade, custo_unitario = :custo_unitario WHERE id_entrada = :id";
    $update = $conn->prepare($varSQL);
    $update->bindValue(':id_produto', $_POST['id_produto']);
    $update->bindValue(':quantidade', $_POST['quantidade']);
    $update->bindValue(':custo_unitario', $_POST['custo_unitario']);
    $update->bindValue(':id', $id, PDO::PARAM_INT);

    if ($update->execute()) {
        header("Location: entradas.php");
        exit;
    } else {
        echo "Erro ao atualizar entrada!";
    }
?>