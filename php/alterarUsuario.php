
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Alterar Usuário</title>
</head>

<body>

    <?php
        include "model.php";

        $conn = conecta("pgsql:host=projetoscti.com.br; port=54432; 
                 dbname=loja5a; 
                 user=loja5a; password=YtjCSCZAWT5f3N24");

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
        $admin = $linha['admin'];
        $excluido = $linha['excluido'];
        $data_exclusao = $linha['data_exclusao'];
    ?>

    <form action="updateUsuario.php" method="post">

        <input type="hidden" name="id" value="<?= $id ?>">

        Nome<br>
        <input type="text" name="nome" value="<?= $nome ?>"><br><br>

        Email<br>
        <input type="email" name="email" value="<?= $email ?>"><br><br>

        Senha<br>
        <input type="password" name="senha" value="<?= $senha ?>"><br><br>

        Telefone<br>
        <input type="text" name="telefone" value="<?= $telefone ?>"><br><br>

        Admin<br>
        <select name="admin">
            <option value="false" <?= $admin == false ? 'selected' : '' ?>>
                Não
            </option>

            <option value="true" <?= $admin == true ? 'selected' : '' ?>>
                Sim
            </option>
        </select>

        <br><br>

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

</body>

</html>

