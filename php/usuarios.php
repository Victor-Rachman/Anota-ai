<?php

include "model.php";
 
        $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");  

        $varSQL = " SELECT * FROM usuario WHERE excluido = false";
        $select = $conn->query($varSQL);
        

        echo "<table border=1'>
                <tr>
                    <td>Id</td>
                    <td>Nome</td>
                    <td>Email</td>
                    <td>Senha</td>                    
                    <td>Telfone</td>
                    <td>Admin</td>
                    <td>Excluido</td>
                    <td>Data de exclusao</td>
                    <td>Imagem</td>
                    <td></td>
                </tr>";

        while ( $linha = $select->fetch() ) {
            echo "
                <tr>
                    <td>{$linha['id_usuario']}</td>
                    <td>{$linha['nome']}</td>
                    <td>{$linha['email']}</td>
                    <td>{$linha['senha']}</td>
                    <td>{$linha['telefone']}</td>
                    <td>{$linha['admin']}</td>
                    <td>{$linha['excluido']}</td>
                    <td>{$linha['data_exclusao']}</td>
                    <td>{$linha['imagem']}</td>  
                    <td><a href=\"alterarUsuario.php?id=".$linha['id_usuario']."\">Edit</a> <a href=\"excluirUsuario.php?id=".$linha['id_usuario']."\">Del</a></td>
                </tr>";   
        }

        echo "</table>
              <a href='adicionarUsuario.php'>
                 Adicionar</center>
              </a>";                    
        
?>