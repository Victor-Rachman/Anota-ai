<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Alterar Entrada</title>
</head>

<body>

    <?php
        include "../model.php";

        $conn = conecta();

        if (!$conn) {
            die("Erro na conexão com o banco de dados.");
        }

        $id = (int)$_GET['id']; 

        $varSQL = "SELECT * FROM entrada WHERE id_entrada = :id";

        $select = $conn->prepare($varSQL);
        $select->bindValue(':id', $id, PDO::PARAM_INT);
        $select->execute();

        $linha = $select->fetch(); 

        $id = $linha['id_entrada'];
        $fk_produto = $linha['fk_produto'];
        $quantidade = $linha['quantidade'];
        $custo_unitario = $linha['custo_unitario'];
        $obs = $linha['obs'];
        $data_entrada = date('Y-m-d', strtotime($linha['data_entrada']));
    ?>

    <form action="updateEntradas.php" method="post">

        <input type="hidden" name="id_entrada" value="<?= $id ?>">

        Produto<br>
        <select name="id_produto" required>
            <?php
                $varSql = "SELECT id_produto, nome FROM produto";
                $select = $conn->query($varSql);
                while ($linha = $select->fetch()) {
                    $selecionado = ($linha['id_produto'] == $fk_produto) ? 'selected' : '';
                    echo "<option value='{$linha['id_produto']}' {$selecionado}>" . htmlspecialchars($linha['nome']) . "</option>";
                }
            ?>
        </select><br><br>

        Quantidade<br>
        <input type="number" name="quantidade" value="<?= $quantidade ?>"><br><br>

        Custo Unitário<br>
        <input type="number" step="0.01" name="custo_unitario" value="<?= $custo_unitario ?>"><br><br>

        Observação<br>
        <input type="text" name="obs" value="<?= $obs ?>"><br><br>

        Data Entrada<br>
        <input type="date" name="data_entrada" value="<?= $data_entrada ?>"><br><br>

        <input type="submit" value="Salvar">

    </form>

</body>

</html>