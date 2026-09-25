<?php
    include "../model.php";
    SaiSeHacker();

    $idl = (int)$_POST['id_produto'];
    $caminhoBanco = $_POST['imagem_atual'] ?? '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['imagem'];
        if ($arquivo['size'] <= 2 * 1024 * 1024) {
            $info = @getimagesize($arquivo['tmp_name']);
            if ($info !== false) {
                $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (isset($tipos[$info['mime']])) {
                    $pasta = "../img/produtos/";
                    if (!is_dir($pasta)) { mkdir($pasta, 0775, true); }
                    $nomeArquivo = 'produto_' . $idl . '.' . $tipos[$info['mime']];
                    if (move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeArquivo)) {
                        $caminhoBanco = 'img/produtos/' . $nomeArquivo;
                    }
                }
            }
        }
    }

    $conn = conecta();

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

    $update->bindValue(':imagem', $caminhoBanco);
    $update->bindValue(':id', $idl, PDO::PARAM_INT);

    if ($update->execute()) {
        header("Location: " . $url_ini . "produtos/produtos.php");
        exit;
    }
?>