<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
</head>
<body>

    <form action="insertProduto.php" method="post">

        Nome<br>
        <input type="text" name="nome"><br><br>

        Descrição<br>
        <input type="text" name="descricao"><br><br>

        Valor Unitário<br>
        <input type="number" step="0.01" name="valor_unitario"><br><br>

        Excluído<br>
        <select name="excluido">
            <option value="false">Não</option>
            <option value="true">Sim</option>
        </select><br><br>

        Data de exclusão<br>
        <input type="date" name="data_exclusao"><br><br>

        Imagem<br>
        <input type="text" name="imagem"><br><br>

        <input type="submit" value="Salvar">

    </form>

</body>
</html>