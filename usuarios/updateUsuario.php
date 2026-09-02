<?php include "_header.php"?>

<?php
    include "../model.php";
    
    $conn = conecta();

    $varSQL = "update usuario set nome = :nome, email = :email,
                senha = :senha, telefone = :telefone,
                excluido = :excluido,
                data_exclusao = :data_exclusao
                WHERE id_usuario = :id";

    $update = $conn->prepare($varSQL);

    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':email', $_POST['email']);
    $update->bindParam(':senha', $_POST['senha']);
    $update->bindParam(':telefone', $_POST['telefone']);
    $update->bindParam(':excluido', $_POST['excluido']);
    $data = $_POST['data_exclusao'];
    if($data == '') {$data = null;}
    $update->bindParam(':data_exclusao', $data);
    $idl = (int)$_POST['id'];
    $update->bindParam(':id', $idl);

    if ($update->execute()) {
        header("Location: usuarios.php");
    }

?>

<?php include "_rodape.php"?>