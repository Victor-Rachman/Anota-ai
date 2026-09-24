<?php
    include "../model.php";
    SaiSeHacker();
    
    $idl = (int)$_POST['id'];
    $caminhoBanco = $_POST['imagem_atual'] ?? '';


    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['imagem'];

        if ($arquivo['size'] <= 2 * 1024 * 1024) {
            $infoImagem = @getimagesize($arquivo['tmp_name']);

            if ($infoImagem !== false) {
                $tiposPermitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                $tipo = $infoImagem['mime'];

                if (isset($tiposPermitidos[$tipo])) {
                    $extensao = $tiposPermitidos[$tipo];
                    $pasta = dirname(__DIR__) . '/img/perfis';

                    if (!is_dir($pasta)) {
                        mkdir($pasta, 0775, true);
                    }

                    $nomeArquivo = 'usuario_' . $idl . '.' . $extensao;

                    if (move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nomeArquivo)) {
                        $caminhoBanco = 'img/perfis/' . $nomeArquivo;
                    }
                }
            }
        }
    }


    $conn = conecta();

    $varSQL = "UPDATE usuario SET nome = :nome, email = :email,
                senha = :senha, telefone = :telefone,
                imagem = :imagem,
                admin = :admin,
                excluido = :excluido,
                data_exclusao = :data_exclusao
                WHERE id_usuario = :id";

    $update = $conn->prepare($varSQL);

    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':email', $_POST['email']);
    $update->bindParam(':senha', $_POST['senha']);
    $update->bindParam(':telefone', $_POST['telefone']);
    $update->bindParam(':imagem', $caminhoBanco); // Bind da imagem
    $update->bindParam(':admin', $_POST['admin']);
    $update->bindParam(':excluido', $_POST['excluido']);

    $data = $_POST['data_exclusao'];
    if($data == '') {$data = null;}
    $update->bindParam(':data_exclusao', $data);
    
    $update->bindParam(':id', $idl);

    if ($update->execute()) {
        header("Location: usuarios.php");
        exit;
    }

?>