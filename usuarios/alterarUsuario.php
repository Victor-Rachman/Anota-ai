<?php 
include "../_header.php";
SaiSeHacker();
?>

    <main>
    <?php

        $conn = conecta();

        $id = (int)$_GET['id']; 

        $varSQL = "SELECT * FROM usuario WHERE id_usuario = :id";

        $select = $conn->prepare($varSQL);
        $select->bindParam(':id', $id);
        $select->execute();

        $linha = $select->fetch(); 

        $id = $linha['id_usuario'];
        $nome = $linha['nome'];
        $email = $linha['email'];
        $senha = $linha['senha'];
        $telefone = $linha['telefone'];
        $imagem = $linha['imagem'];
        $admin = $linha['admin'];
        $excluido = $linha['excluido'];
        $data_exclusao = $linha['data_exclusao'];
    ?>

    <form action="<?= $url_ini ?>usuarios/updateUsuario.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="imagem_atual" value="<?= $imagem ?>">

        Nome<br>
        <input type="text" name="nome" value="<?= $nome ?>" required><br><br>

        Email<br>
        <input type="email" name="email" value="<?= $email ?>" required><br><br>

       Senha<br>
<input type="password" name="senha" value="" placeholder="Preencha apenas se quiser alterar"><br>
<small style="color: #6E775C;">Deixe em branco para manter a senha atual.</small><br><br> 
<!--Para segurança do usuário e manter a ordem legal da LGPD rpzd-->

        Telefone<br>
        <input type="text" name="telefone" value="<?= $telefone ?>"><br><br>

        Imagem<br>
        <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp"><br><br>

        Admin<br>
        <select name="admin" required>
            <option value="0" <?= $admin == false ? 'selected' : '' ?>>Não</option>
            <option value="1" <?= $admin == true ? 'selected' : '' ?>>Sim</option>
        </select><br><br>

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

        <input type="submit" value="Salvar">

    </form>
    </main>
<?php include "../_rodape.php";?>