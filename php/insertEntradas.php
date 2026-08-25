<?php
    include ("model.php");
    $conn = conecta();
    
    $varSQL = "INSERT INTO entrada
(fk_produto, obs, quantidade, custo_unitario, data_entrada)
VALUES
(:fk_produto, :obs, :quantidade, :custo_unitario, NOW())";
    $insert = $conn->prepare($varSQL);
    $insert->bindValue(':fk_produto', $_POST['id_produto']);
    $insert->bindValue(':obs', $_POST['obs']);
    $insert->bindValue(':quantidade', $_POST['quantidade']);
    $insert->bindValue(':custo_unitario', $_POST['custo_unitario']);

    if ($insert->execute()) {
        header("Location: entradas.php");
        exit;
    } else {
        echo "Erro ao cadastrar entrada!";
    }
?>