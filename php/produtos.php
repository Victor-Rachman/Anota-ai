<?php

include "model.php";
 
        $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");  

        $varSQL = " SELECT * FROM produto WHERE excluido = false";
        $select = $conn->query($varSQL);
        

        echo "<table border='1'>
                <tr>
                    <td>Id</td>
                    <td>Nome</td>
                    <td>Descrição</td>
                    <td>Valor Unitário</td>                    
                    <td>Excluido</td>
                    <td>Data de exclusao</td>
                    <td>Imagem</td>
                    <td></td>
                </tr>";

        while ( $linha = $select->fetch() ) {
            echo "
                <tr>
                    <td>{$linha['id_produto']}</td>
                    <td>{$linha['nome']}</td>
                    <td>{$linha['descricao']}</td>
                    <td>{$linha['valor_unitario']}</td>
                    <td>{$linha['excluido']}</td>
                    <td>{$linha['data_exclusao']}</td>
                    <td>{$linha['imagem']}</td>  
                    <td><a href=\"alterarProduto.php?id=".$linha['id_produto']."\">Edit</a> <a href=\"excluirProduto.php?id=".$linha['id_produto']."\">Del</a></td>
                </tr>";   
        }

        echo "</table>
              <a href='adicionarProduto.php'>
                 Adicionar</center>
              </a>";                    
        
?>