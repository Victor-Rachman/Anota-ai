<?php include "_header.php"?>

<?php
    include "../model.php";
    $conn = conecta();

    $imagemAtual = $_POST['imagem_atual'] ?? 'sem foto'; //pega a imagem atual do produto
    $novaImagem = salvaUpload($_POST['nome'], "imagens/cursos", $_FILES, 'imagem'); //salva imagem nova
    $imagemFinal = $novaImagem ? : $imagemAtual; //se não houver nova imagem, mantém a imagem atual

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

    $update->bindValue(':imagem', $imagemFinal);
    $idl = (int)$_POST['id_produto'];
    $update->bindValue(':id', $idl, PDO::PARAM_INT);

    if ($update->execute()) {
        header("Location: produtos.php");
        exit;
    }

    
?>

<?php include "_rodape.php"?>