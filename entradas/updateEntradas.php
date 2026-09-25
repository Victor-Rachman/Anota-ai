<?php
include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: " . $url_ini . "entradas/entradas.php");
    exit;
}

$conn = conecta();

if (!$conn) {
    die("Erro na conexão com o banco de dados.");
}

$id = isset($_POST['id_entrada']) ? (int)$_POST['id_entrada'] : 0;

if ($id <= 0) {
    header("Location: " . $url_ini . "entradas/entradas.php");
    exit;
}

$varSQL = "UPDATE entrada 
           SET fk_produto = :fk_produto, 
               quantidade = :quantidade, 
               custo_unitario = :custo_unitario,
               obs = :obs,
               data_entrada = :data_entrada
           WHERE id_entrada = :id";

$update = $conn->prepare($varSQL);
$update->bindValue(':fk_produto', $_POST['fk_produto']);
$update->bindValue(':quantidade', $_POST['quantidade']);
$update->bindValue(':custo_unitario', $_POST['custo_unitario']);
$update->bindValue(':obs', $_POST['obs'] ?? '');
$update->bindValue(':data_entrada', $_POST['data_entrada']);
$update->bindValue(':id', $id, PDO::PARAM_INT);

if ($update->execute()) {
    header("Location: " . $url_ini . "entradas/entradas.php");
    exit;
} else {
    echo "Erro ao atualizar entrada!";
}
?>