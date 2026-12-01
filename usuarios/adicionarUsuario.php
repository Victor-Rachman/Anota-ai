<?php 
include "../_header.php";
SaiSeHacker();
?>

    <main>
    
        <form action="<?= $url_ini ?>usuarios/insertUsuario.php" method="post" enctype="multipart/form-data">

            Nome<br>
            <input type="text" name="nome" required><br><br>

            Email<br>
            <input type="email" name="email" required><br><br>

            Senha<br>
            <input type="password" name="password" required minlength="4"><br><br>

            Confirme a senha<br>
            <input type="password" name="confirm_password" required minlength="4"><br><br>

            Telefone<br>
            <input type="text" name="telefone"><br><br>

            Imagem<br>
            <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp"><br><br>

            Admin<br>
            <select name="admin" required>
                <option value="0">Não</option>
                <option value="1">Sim</option>
            </select><br><br>

            <input type="submit" value="Salvar">

        </form>
    </main>
<?php include "../_rodape.php";?>