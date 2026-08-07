<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>
<body>

    <form action="insertUsuario.php" method="post">

        Nome<br>
        <input type="text" name="nome"><br><br>

        Email<br>
        <input type="email" name="email"><br><br>

        Senha<br>
        <input type="password" name="senha"><br><br>

        Telefone<br>
        <input type="text" name="telefone"><br><br>

        Admin<br>
        <select name="admin">
            <option value="false">Não</option>
            <option value="true">Sim</option>
        </select><br><br>

        Excluído<br>
        <select name="excluido">
            <option value="false">Não</option>
            <option value="true">Sim</option>
        </select><br><br>

        Data de exclusão<br>
        <input type="date" name="data_exclusao"><br><br>

        <input type="submit" value="Salvar">

    </form>

</body>
</html>