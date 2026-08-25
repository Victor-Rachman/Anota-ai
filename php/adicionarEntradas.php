<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Entradas</title>
</head>
<body>
    
    <form action="insertEntradas.php" method="post">

        Produto<br>
        <input type="text" name="id_produto"><br><br>

        Observação<br>
        <input type="text" name="obs"><br><br>

        Quantidade<br>
        <input type="number" name="quantidade"><br><br>

        Custo Unitário<br>
        <input type="number" step="0.01" name="custo_unitario"><br><br>

        Data Entrada<br>
        <input type="date" name="data_entrada"><br><br>

        <input type="submit" value="Salvar">
</body>
</html>