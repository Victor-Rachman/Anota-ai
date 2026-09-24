<?php
    include "../model.php";
    SaiSeHacker();
    
    $conn = conecta();
    $caminhoImagem = salvaUpload($_POST['nome'], "imagens/usuarios", $_FILES, 'imagem');

    $varSQL = "update usuario set nome = :nome, email = :email,
                senha = :senha, telefone = :telefone,
                admin = :admin,
                excluido = :excluido,
                imagem = :imagem,
                data_exclusao = :data_exclusao
                WHERE id_usuario = :id";

    $update = $conn->prepare($varSQL);

    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':email', $_POST['email']);
    $update->bindParam(':senha', $_POST['senha']);
    $update->bindParam(':telefone', $_POST['telefone']);
    $update->bindParam(':admin', $_POST['admin']);
    $update->bindParam(':excluido', $_POST['excluido']);
    $update->bindValue(':imagem', $caminhoImagem ?? '');
    
    $data = $_POST['data_exclusao'];
    if($data == '') {$data = null;}
    $update->bindParam(':data_exclusao', $data);
    
    $idl = (int)$_POST['id'];
    $update->bindParam(':id', $idl);

    if ($update->execute()) {
        header("Location: usuarios.php");
        exit;
    }

?>