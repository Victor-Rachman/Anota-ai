<?php 
include "../_header.php";
SaiSeHacker();
?>

    <main>
    <?php

        $conn = conecta();  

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
                    <td>Imagem</td>
                    <td></td>
                </tr>";

        while ( $linha = $select->fetch() ) {
            $arquivo = $linha['imagem'];
            if(!empty($linha['imagem']) && file_exists("../".$arquivo)){
                $tagImagem = "<img src='$url_ini/$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
            }else{
                $tagImagem = "<i>Sem foto</i>";
            }   
            echo "
                <tr>
                    <td>{$linha['id_usuario']}</td>
                    <td>{$linha['nome']}</td>
                    <td>{$linha['email']}</td>
                    <td>{$linha['senha']}</td>
                    <td>{$linha['telefone']}</td>
                    <td>{$linha['admin']}</td>
                    <td>{$tagImagem}</td>  
                    <td><a href=\"alterarUsuario.php?id=".$linha['id_usuario']."\">Edit</a> <a href=\"excluirUsuario.php?id=".$linha['id_usuario']."\">Del</a></td>
                </tr>";   
        }

        echo "</table>
              <a href='adicionarUsuario.php'>
                 Adicionar</center>
              </a>";                    
        
    ?>
    </main>
<?php include "../_rodape.php";?>