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

    $varSQL = "
            SELECT 
                p.id_produto,
                p.nome,
                p.descricao,
                p.valor_unitario,
                p.imagem,
                (COALESCE(e.total_entradas, 0) - COALESCE(c.total_saidas, 0)) AS estoque_atual
            FROM produto p
            LEFT JOIN (
                SELECT fk_produto, SUM(quantidade) AS total_entradas
                FROM ENTRADA
                GROUP BY fk_produto
            ) e ON p.id_produto = e.fk_produto
            LEFT JOIN (
                SELECT cp.fk_produto, SUM(cp.quantidade) AS total_saidas
                FROM COMPRA_PRODUTO cp
                JOIN COMPRA c ON cp.fk_compra = c.id_compra
                WHERE c.status IN ('reservado', 'entregue')
                GROUP BY cp.fk_produto
            ) c ON p.id_produto = c.fk_produto
            WHERE p.excluido = false
            ORDER BY p.id_produto ASC
        ";
    $select = $conn->query($varSQL);


    echo "<table border='1'>
                <tr>
                    <td>Id</td>
                    <td>Nome</td>
                    <td>Descrição</td>
                    <td>Valor Unitário</td>   
                    <td>Estoque Atual</td>                 
                    <td>Imagem</td>
                    <td></td>
                </tr>";

    while ($linha = $select->fetch()) {
        $arquivo = $linha['imagem'];
        if (!empty($linha['imagem']) && file_exists("../" . $arquivo)) {
            if ($url_ini == "")
                $tagImagem = "<img src='$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
            else
                $tagImagem = "<img src='$url_ini$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
        } else {
            $tagImagem = "<i>Sem foto</i>";
        }

        $valorFormatado = "R$ " . number_format($linha['valor_unitario'], 2, ',', '.');
        $estoque = $linha['estoque_atual'];

        echo "
                <tr>
                    <td>{$linha['id_produto']}</td>
                    <td>{$linha['nome']}</td>
                    <td>{$linha['descricao']}</td>
                    <td>{$valorFormatado}</td>
                    <td><strong>{$estoque}</strong></td>
                    <td>{$tagImagem}</td>  
                    <td><a href=\"" . $url_ini . "produtos/alterarProduto.php?id=" . $linha['id_produto'] . "\">Edit</a> <a href=\"" . $url_ini . "produtos/excluirProduto.php?id=" . $linha['id_produto'] . "\">Del</a></td>
                </tr>";
    }

    echo "</table>
              <br>
              <a href='" . $url_ini . "produtos/adicionarProduto.php'>
                 Adicionar
              </a>";
    ?>
</main>
<?php include "../_rodape.php"; ?>