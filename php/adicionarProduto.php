<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
</head>
<body>

    <form action="insertProduto.php" method="post" enctype="multipart/form-data">

        Nome<br>
        <input type="text" name="nome"><br><br>

        Descrição<br>
        <input type="text" name="descricao"><br><br>

        Valor Unitário<br>
        <input type="number" step="0.01" name="valor_unitario"><br><br>

        Imagem<br>
        <input type="file" name="imagem"><br><br>''

        <input type="submit" value="Salvar">

    </form>

</body>
</html>