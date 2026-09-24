<?php
include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: entradas.php");
    exit;
}

$conn = conecta();


if (!$conn) {
    die("Erro na conexão com o banco de dados.");
}


$varSQL = "INSERT INTO entrada
            (fk_produto, obs, quantidade, custo_unitario, data_entrada)
           VALUES
            (:fk_produto, :obs, :quantidade, :custo_unitario, :data_entrada)";

$insert = $conn->prepare($varSQL);


$insert->bindValue(':fk_produto', $_POST['fk_produto']);
$insert->bindValue(':obs', $_POST['obs']);
$insert->bindValue(':quantidade', $_POST['quantidade']);
$insert->bindValue(':custo_unitario', $_POST['custo_unitario']);
$insert->bindValue(':data_entrada', $_POST['data_entrada']); 

if ($insert->execute()) {
    header("Location: entradas.php");
    exit;
} else {
    echo "Erro ao cadastrar entrada!";
}
?>