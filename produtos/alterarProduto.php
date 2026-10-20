<?php 
include "../_header.php";
SaiSeHacker();
?>

    <main>
    <?php

        $conn = conecta();

        $id = (int)$_GET['id']; 

        $varSQL = "SELECT * FROM produto WHERE id_produto = :id";

        $select = $conn->prepare($varSQL);
        $select->bindValue(':id', $id, PDO::PARAM_INT);
        $select->execute();

        $linha = $select->fetch(); 

        $id = $linha['id_produto'];
        $nome = $linha['nome'];
        $descricao = $linha['descricao'];
        $valor_unitario = $linha['valor_unitario'];
        $excluido = $linha['excluido'];
        $data_exclusao = $linha['data_exclusao'];
        $imagem = $linha['imagem'];
    ?>

    <form action="<?= $url_ini ?>produtos/updateProduto.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id_produto" value="<?= $id ?>">
        <input type="hidden" name="imagem_atual" value="<?= $imagem ?>"> <!--caso não queira mudar a imagem-->

        Nome<br>
        <input type="text" name="nome" value="<?= $nome ?>"><br><br>

        Descrição<br>
        <input type="text" name="descricao" value="<?= $descricao ?>"><br><br>

        Valor Unitário<br>
        <input type="number" step="0.01" name="valor_unitario" value="<?= $valor_unitario ?>"><br><br>

        Excluído<br>
        <select name="excluido">
            <option value="false" <?= $excluido == false ? 'selected' : '' ?>>
                Não
            </option>

            <option value="true" <?= $excluido == true ? 'selected' : '' ?>>
                Sim
            </option>
        </select>

        <br><br>

        Data de exclusão<br>
        <input type="date" name="data_exclusao" value="<?= $data_exclusao ?>">

        <br><br>
        
        Imagem Atual<br>
        <?php if (!empty($imagem) && file_exists("../" . $imagem)): ?>
            <img src="<?= $url_ini . $imagem ?>" width="100" alt="Imagem do Produto"><br>
        <?php else: ?>
            <i>Sem imagem cadastrada</i><br>
        <?php endif; ?>

        <br>Trocar Imagem (Opcional)<br>
        <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp">

        <br><br>

        <input type="submit" value="Salvar">

    </form>
    </main>         

<?php include "../_rodape.php";?>