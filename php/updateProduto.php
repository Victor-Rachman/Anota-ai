<?php
    include "model.php";
    $conn = conecta("pgsql:host=projetoscti.com.br; port=54432;
                     dbname=loja5a;
                     user=loja5a; password=YtjCSCZAWT5f3N24");

    $varSQL = "UPDATE produto SET nome = :nome, descricao = :descricao,
                valor_unitario = :valor_unitario, excluido = :excluido,
                data_exclusao = :data_exclusao, imagem = :imagem
                WHERE id_produto = :id";

    $update = $conn->prepare($varSQL);

    $update->bindValue(':nome', $_POST['nome']);
    $update->bindValue(':descricao', $_POST['descricao']);
    $update->bindValue(':valor_unitario', $_POST['valor_unitario']);
    $update->bindValue(':excluido', $_POST['excluido']);
    $data = $_POST['data_exclusao'];
    if($data == '') {$data = null;}
    $update->bindValue(':data_exclusao', $data);
    $update->bindValue(':imagem', $_POST['imagem']);
    $idl = (int)$_POST['id_produto'];
    $update->bindValue(':id', $idl, PDO::PARAM_INT);

    if ($update->execute()) {
        header("Location: produtos.php");
    }

?>