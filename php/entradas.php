<?php

include "model.php";

    $conn = conecta();
    if(!$conn){
        echo "Erro na conexão";
    }
    $varSQL = " SELECT * FROM entrada";
    $select = $conn->query($varSQL);

    echo "<table border='1'>
            <tr>
                <td>Id</td>
                <td>Produto</td>
                <td>Quantidade</td>
                <td>Custo Unitário</td>                    
                <td>Data Entrada</td>
            </tr>";

    while ( $linha = $select->fetch() ) {
        echo "
            <tr>
                <td>{$linha['id_entrada']}</td>
                <td>{$linha['id_produto']}</td>
                <td>{$linha['quantidade']}</td>
                <td>{$linha['custo_unitario']}</td>
                <td>{$linha['data_entrada']}</td>
            </tr>";
    }

    echo "</table>
          <a href='adicionarEntradas.php'>
             Adicionar</center>
          </a>";
        


?>