
<?php
    include "model.php";
    $conn = conecta("pgsql:host=projetoscti.com.br; port=54432;
                     dbname=loja5a;
                     user=loja5a; password=YtjCSCZAWT5f3N24");

    $varSQL = "update usuario set nome = :nome, email = :email,
                senha = :senha, telefone = :telefone,
                admin = :admin, excluido = :excluido,
                data_exclusao = :data_exclusao
                WHERE id_usuario = :id";

    $update = $conn->prepare($varSQL);

    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':email', $_POST['email']);
    $update->bindParam(':senha', $_POST['senha']);
    $update->bindParam(':telefone', $_POST['telefone']);
    $update->bindParam(':admin', $_POST['admin']);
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