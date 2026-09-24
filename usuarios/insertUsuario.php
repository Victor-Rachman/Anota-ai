<?php

include "../model.php";
SaiSeHacker();

if (empty($_POST)) {
    header("Location: usuarios.php");
    exit;
}


$caminhoBanco = "";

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


                $nomeArquivo = 'usuario_' . time() . '_' . uniqid() . '.' . $extensao;

                if (move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nomeArquivo)) {
                    $caminhoBanco = 'img/perfis/' . $nomeArquivo;
                }
            }
        }
    }
}

// ===============================
// BANCO DE DADOS
// ===============================
$conn = conecta();

// Corrigido SQL: faltava o placeholder :imagem no VALUES
$varSQL = "INSERT INTO usuario
(nome, email, telefone, senha, imagem, admin, excluido)
VALUES
(:nome, :email, :telefone, :senha, :imagem, :admin, false)";

$insert = $conn->prepare($varSQL);
$insert->bindValue(':nome', $_POST['nome']);
$insert->bindValue(':email', $_POST['email']);
$insert->bindValue(':telefone', $_POST['telefone']);
$insert->bindValue(':senha', password_hash($_POST['senha'], PASSWORD_DEFAULT));
$insert->bindValue(':imagem', $caminhoBanco); // Bind da imagem inserido
$insert->bindValue(':admin', isset($_POST['admin']) && $_POST['admin'] == '1', PDO::PARAM_BOOL);

if ( $insert->execute() ) {
    header("Location: usuarios.php");
    exit;
} else {
    echo "Erro ao cadastrar usuario !";
} 

?>