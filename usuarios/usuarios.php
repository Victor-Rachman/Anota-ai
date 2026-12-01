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

        $varSQL = " SELECT * FROM usuario WHERE excluido = false ORDER BY id_usuario ASC";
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
                if($url_ini == "/")
                    $tagImagem = "<img src='$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
                else
                    $tagImagem = "<img src='$url_ini$arquivo' width='80' height='auto' alt='{$linha['nome']}'>";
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
                    <td><a href=\"".$url_ini."usuarios/alterarUsuario.php?id=".$linha['id_usuario']."\">Edit</a> <a href=\"".$url_ini."usuarios/excluirUsuario.php?id=".$linha['id_usuario']."\">Del</a></td>
                </tr>";   
        }

        echo "</table>
              <a href='".$url_ini."usuarios/adicionarUsuario.php'>
                 Adicionar</center>
              </a>";                    
        
    ?>
    </main>
<?php include "../_rodape.php";?>