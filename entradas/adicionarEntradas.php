<?php
include "../model.php";

$conn = conecta();

if (!$conn) {
    die("Erro na conexão com o banco de dados.");
}
?>

<?php include "_header.php"?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Entradas</title>
</head>
<body>
    
    <form action="insertEntradas.php" method="post">

        <label for="fk_produto">Produto</label><br>
        <select name="fk_produto" id="fk_produto" required>
            <option value="">Selecione um produto</option>
            <?php
            $varSQL = "SELECT id_produto, nome FROM produto";
            $select = $conn->query($varSQL);
            while ($linha = $select->fetch()) {
                echo "<option value='{$linha['id_produto']}'>" . htmlspecialchars($linha['nome']) . "</option>";
            }
            ?>
        </select><br><br>

        <label for="quantidade">Quantidade</label><br>
        <input type="number" name="quantidade" id="quantidade" required><br><br>

        <label for="custo_unitario">Custo Unitário</label><br>
        <input type="number" step="0.01" name="custo_unitario" id="custo_unitario" required><br><br>

        <label for="obs">Observação</label><br>
        <input type="text" name="obs" id="obs"><br><br>

        <label for="data_entrada">Data Entrada</label><br>
        <input type="date" name="data_entrada" id="data_entrada" required><br><br>

        <input type="submit" value="Salvar">
    </form>
    <?php include "_rodape.php"?>
</body>
</html>