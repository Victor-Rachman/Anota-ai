<?php

include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: " . $url_ini . "produtos/produtos.php");
    exit;
}

$caminhoBanco = "";

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $arquivo = $_FILES['imagem'];
    if ($arquivo['size'] <= 2 * 1024 * 1024) {
        $info = @getimagesize($arquivo['tmp_name']);
        if ($info !== false) {
            $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (isset($tipos[$info['mime']])) {
                $pasta = "../img/produtos/";
                if (!is_dir($pasta)) { mkdir($pasta, 0775, true); }
                $nomeArquivo = 'produto_' . time() . '_' . uniqid() . '.' . $tipos[$info['mime']];
                if (move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeArquivo)) {
                    $caminhoBanco = 'img/produtos/' . $nomeArquivo;
                }
            }
        }
    }
}

$conn = conecta();

$varSQL = "INSERT INTO produto
(nome, descricao, valor_unitario, imagem)
VALUES
(:nome, :descricao, :valor_unitario, :imagem)";

$insert = $conn->prepare($varSQL);
$insert->bindValue(':nome', $_POST['nome']);
$insert->bindValue(':descricao', $_POST['descricao']);
$insert->bindValue(':valor_unitario', $_POST['valor_unitario']);
$insert->bindValue(':imagem', $caminhoBanco);

if ( $insert->execute() ) {
    header("Location: " . $url_ini . "produtos/produtos.php");
    exit;
}  else {
    echo "Erro ao cadastrar produto !";
} 

?>