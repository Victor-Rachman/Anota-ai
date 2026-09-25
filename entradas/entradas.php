<?php 
include "../_header.php";
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade-crud.css">

<?php
SaiSeHacker();
?>

    <main>
    <?php
    $conn = conecta();

    if (!$conn) {
        die("Erro na conexão com o banco de dados.");
    }

    $varSQL = "SELECT * FROM entrada";
    $select = $conn->query($varSQL);


    echo "<table border='1'>
            <tr>
                <td>Id</td>
                <td>Produto</td>
                <td>Quantidade</td>
                <td>Custo Unitário</td> 
                <td>Observação</td>                    
                <td>Data Entrada</td>
                <td></td>
            </tr>";


    while ($linha = $select->fetch()) {
        echo "
            <tr>
                <td>{$linha['id_entrada']}</td>
                <td>{$linha['fk_produto']}</td>
                <td>{$linha['quantidade']}</td>
                <td>R$ " . number_format($linha['custo_unitario'], 2, ',', '.') . "</td>
                <td>" . htmlspecialchars($linha['obs'] ?? '') . "</td>
                <td>" . date('d/m/Y', strtotime($linha['data_entrada'])) . "</td>
                <td><a href=\"".$url_ini."entradas/alterarEntradas.php?id=".$linha['id_entrada']."\">Edit</a> <a href=\"".$url_ini."entradas/excluirEntradas.php?id=".$linha['id_entrada']."\">Del</a></td>            </tr>";
    }

        echo "</table>
              <a href='".$url_ini."entradas/adicionarEntradas.php'>
                 Adicionar</center>
              </a>";  

    ?>
    </main>
<?php include "../_rodape.php";?>