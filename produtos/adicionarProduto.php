<?php 
include "../_header.php";
SaiSeHacker();
?>

<main>
    <form action="<?= $url_ini ?>produtos/insertProduto.php" method="post" enctype="multipart/form-data">

        Nome<br>
        <input type="text" name="nome"><br><br>

        Descrição<br>
        <input type="text" name="descricao"><br><br>

        Valor Unitário<br>
        <input type="number" step="0.01" name="valor_unitario"><br><br>

        Imagem<br>
        <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp"><br><br>

        <input type="submit" value="Salvar">

    </form>
</main>
<?php include "../_rodape.php";?>