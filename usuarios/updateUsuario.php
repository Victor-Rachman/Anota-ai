<?php
    include "../model.php";
    SaiSeHacker();
    
    $senhaDigitada = $_POST['senha'];
    $idl = (int)$_POST['id'];
    $caminhoBanco = $_POST['imagem_atual'] ?? '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['imagem'];
        if ($arquivo['size'] <= 2 * 1024 * 1024) {
            $info = @getimagesize($arquivo['tmp_name']);
            if ($info !== false) {
                $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (isset($tipos[$info['mime']])) {
                    $pasta = "../img/perfis/";
                    if (!is_dir($pasta)) { mkdir($pasta, 0775, true); }
                    $nomeArquivo = 'usuario_' . $idl . '.' . $tipos[$info['mime']];
                    if (move_uploaded_file($arquivo['tmp_name'], $pasta . $nomeArquivo)) {
                        $caminhoBanco = 'img/perfis/' . $nomeArquivo;
                    }
                }
            }
        }
    }

    $conn = conecta();

    if (!empty($senhaDigitada)) {
        $senhaHash = password_hash($senhaDigitada, PASSWORD_DEFAULT);

        $varSQL = "update usuario set nome = :nome, email = :email,
                    senha = :senha, telefone = :telefone, imagem = :imagem,
                    admin = :admin,
                    excluido = :excluido,
                    data_exclusao = :data_exclusao
                    WHERE id_usuario = :id";
        $update = $conn->prepare($varSQL);
        $update->bindParam(':senha', $senhaHash);
    }
    else{
        $varSQL = " update usuario set nome = :nome, 
                    email = :email,
                    telefone = :telefone,
                    imagem = :imagem,
                    admin = :admin,
                    excluido = :excluido,
                    data_exclusao = :data_exclusao
                    WHERE id_usuario = :id";
        $update = $conn->prepare($varSQL);
    }

    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':email', $_POST['email']);
    $update->bindParam(':telefone', $_POST['telefone']);
    $update->bindParam(':imagem', $caminhoBanco);
    $update->bindParam(':admin', $_POST['admin']);
    $update->bindParam(':excluido', $_POST['excluido']);

    $data = $_POST['data_exclusao'];
    if($data == '') {$data = null;}
    $update->bindParam(':data_exclusao', $data);
    
    $update->bindParam(':id', $idl);

    if ($update->execute()) {
        header("Location: " . $url_ini . "usuarios/usuarios.php");
        exit;
    }

?>