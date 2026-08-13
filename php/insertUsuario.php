


<?php

include "model.php";
    $conn = conecta();
   $varSQL = "INSERT INTO usuario
(nome, email, senha, telefone, imagem)
VALUES
(:nome, :email, :senha, :telefone, :imagem)";
    $insert = $conn->prepare($varSQL);
    $insert->bindValue(':nome', $_POST['nome']);
    $insert->bindValue(':email', $_POST['email']);
    $insert->bindValue(':senha', $_POST['senha']);
    $insert->bindValue(':telefone', $_POST['telefone']);

    $insert->bindValue(':imagem', ' ');
    
   //Aqui você adiciona a lógica de salvar imagem
    if ( $insert->execute() ) {
         //salvaUpload($conn->lastInsertId(),"imagens/cursos", 
         //            $_FILES, 'arquivo');
    }  

    header("Location: usuarios.php");

?>