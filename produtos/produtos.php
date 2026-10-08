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

        $varSQL = " SELECT * FROM produto WHERE excluido = false";
        $select = $conn->query($varSQL);
        

        echo "<table border='1'>
                <tr>
                    <td>Id</td>
                    <td>Nome</td>
                    <td>Descrição</td>
                    <td>Valor Unitário</td>                    
                    <td>Imagem</td>
                    <td></td>
                </tr>";

        while ( $linha = $select->fetch() ) {
            $arquivo = $linha['imagem'];
            if(!empty($linha['imagem']) && file_exists("../".$arquivo)){
                if($url_ini == "")
                    $tagImagem = "<img src='$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
                else
                    $tagImagem = "<img src='$url_ini$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
            }else{
                $tagImagem = "<i>Sem foto</i>";
            }   
            echo "
                <tr>
                    <td>{$linha['id_produto']}</td>
                    <td>{$linha['nome']}</td>
                    <td>{$linha['descricao']}</td>
                    <td>{$linha['valor_unitario']}</td>
                    <td>{$tagImagem}</td>  
                    <td><a href=\"".$url_ini."produtos/alterarProduto.php?id=".$linha['id_produto']."\">Edit</a> <a href=\"".$url_ini."produtos/excluirProduto.php?id=".$linha['id_produto']."\">Del</a></td>
                </tr>";   
        }

        echo "</table>
              <a href='".$url_ini."produtos/adicionarProduto.php'>
                 Adicionar</center>
              </a>";                    
    ?> 
</main>
<?php include "../_rodape.php";?>