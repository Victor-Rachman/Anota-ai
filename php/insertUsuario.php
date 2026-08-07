


<?php

include "model.php";
    $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");
   $varSQL = "INSERT INTO usuario
(nome, email, senha, telefone, admin, excluido, data_exclusao, imagem)
VALUES
(:nome, :email, :senha, :telefone, :admin, :excluido, :data_exclusao, :imagem)";
    $insert = $conn->prepare($varSQL);
    $insert->bindValue(':nome', $_POST['nome']);
    $insert->bindValue(':email', $_POST['email']);
    $insert->bindValue(':senha', $_POST['senha']);
    $insert->bindValue(':telefone', $_POST['telefone']);
    $insert->bindValue(':admin', $_POST['admin']);
    $insert->bindValue(':excluido', $_POST['excluido']);
    if (empty($_POST['data_exclusao'])) {
        $dataExclusao = null;
    } else {
        $dataExclusao = $_POST['data_exclusao'];
    }
    $insert->bindValue(':data_exclusao', $dataExclusao, PDO::PARAM_STR);
    $insert->bindValue(':imagem', ' ');
    
   
    if ( $insert->execute() ) {
         //salvaUpload($conn->lastInsertId(),"imagens/cursos", 
         //            $_FILES, 'arquivo');
    }  

    header("Location: usuarios.php");

?>