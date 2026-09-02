<!DOCTYPE html>
<html lang="pt-BR">

<?php include "_header.php"?>

<body>

    <form action="insertUsuario.php" method="post" enctype="multipart/form-data">

        Nome<br>
        <input type="text" name="nome"><br><br>

        Email<br>
        <input type="email" name="email"><br><br>

        Senha<br>
        <input type="password" name="senha"><br><br>

        Telefone<br>
        <input type="text" name="telefone"><br><br>

        Foto de Perfil<br>
        <input type="file" name="imagem"><br><br>
        <input type="submit" value="Salvar">

    </form>
    <?php include "_rodape.php"?>
</body>
</html>