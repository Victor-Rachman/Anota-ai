<?php
include "_header.php";

$mensagem = "";
$usuario = null;

// Verifica se está logado
if (!isset($_SESSION['id'])) {
    echo "<script>window.location.href = '" . $url_ini . "login.php';</script>";
    exit;
}

$idUsuario = $_SESSION['id'];

$conn = conecta();

// Busca os dados do usuário
$sql = "SELECT id_usuario, nome, email, telefone, imagem
        FROM usuario
        WHERE id_usuario = :id
        AND NOT excluido";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idUsuario);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "<script>window.location.href = '" . $url_ini . "logout.php';</script>";
    exit;
}


// ===============================
// SALVAR ALTERAÇÕES
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $novoNome = trim($_POST['nome'] ?? '');
    $novoTelefone = trim($_POST['telefone'] ?? '');

    if ($novoNome === '') {

        $mensagem = "Digite seu nome.";

    }  else {

        $imagem = $usuario['imagem'];

        // ===============================
        // UPLOAD DA FOTO
        // ===============================
        if (
            isset($_FILES['imagem']) &&
            $_FILES['imagem']['error'] === UPLOAD_ERR_OK
        ) {

            $arquivo = $_FILES['imagem'];

            // Limite de 2 MB
            if ($arquivo['size'] > 2 * 1024 * 1024) {

                $mensagem = "A imagem deve ter no máximo 2 MB.";

            } else {

                // Verifica se realmente é uma imagem
                $infoImagem = getimagesize($arquivo['tmp_name']);

                if ($infoImagem === false) {

                    $mensagem = "O arquivo enviado não é uma imagem válida.";

                } else {

                    $tipo = $infoImagem['mime'];

                    $tiposPermitidos = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($tiposPermitidos[$tipo])) {

                        $mensagem = "Use uma imagem JPG, PNG ou WEBP.";

                    } else {

                        $extensao = $tiposPermitidos[$tipo];

                        // Cria a pasta caso não exista
                        $pasta = __DIR__ . '/img/perfis';

                        if (!is_dir($pasta)) {
                            if (!mkdir($pasta, 0775, true)) {
                                $mensagem = "Não foi possível criar a pasta de fotos.";
                            }
                        }

                        // Nome da imagem baseado no ID do usuário
                        $nomeArquivo = 'usuario_' . $idUsuario . '.' . $extensao;

                        $caminhoFisico = $pasta . '/' . $nomeArquivo;
                        $caminhoBanco = 'img/perfis/' . $nomeArquivo;

                        if ($mensagem === "") {

                            if (move_uploaded_file($arquivo['tmp_name'], $caminhoFisico)) {

                                $imagem = $caminhoBanco;

                            } else {

                                $mensagem = "Erro ao salvar a imagem no servidor.";
                            }
                        }
                    }
                }
            }
        }


        // ===============================
        // ATUALIZA BANCO
        // ===============================
        if ($mensagem === "") {

            $sql = "UPDATE usuario
                    SET nome = :nome,
                        telefone = :telefone,
                        imagem = :imagem
                    WHERE id_usuario = :id";

            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':nome', $novoNome);
            $stmt->bindParam(':telefone', $novoTelefone);
            $stmt->bindParam(':imagem', $imagem);
            $stmt->bindParam(':id', $idUsuario);

            if ($stmt->execute()) {

                // Atualiza o nome da sessão
                $_SESSION['nome'] = $novoNome;

                // Atualiza os dados mostrados na página
                $usuario['nome'] = $novoNome;
                $usuario['telefone'] = $novoTelefone;
                $usuario['imagem'] = $imagem;

                $mensagem = "Perfil atualizado com sucesso!";

            } else {

                $mensagem = "Não foi possível atualizar o perfil.";
            }
        }
    }
}
?>

<link rel="stylesheet" href="<?= $url_ini ?>css/conta.css">
<link rel="stylesheet" href="<?= $url_ini ?>css/responsividade.css">
<script src="js/telefone.js" defer></script>

<main class="pagina-conta">

    <div class="conta-card">

        <div class="conta-cabecalho">
            <h1>Meu Perfil</h1>
            <p>Edite seus dados da conta.</p>
        </div>

        <form method="POST" enctype="multipart/form-data">

            <div class="foto-perfil">

                <?php if (!empty($usuario['imagem'])): ?>

                    <img
                        src="<?= $url_ini . htmlspecialchars($usuario['imagem']) ?>"
                        alt="Foto de perfil"
                        class="imagem-perfil"
                        id="preview-foto"
                    >

                <?php else: ?>

                    <div class="imagem-perfil sem-foto" id="preview-foto">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>

                <?php endif; ?>

                <label for="imagem" class="btn-imagem">
                    Escolher foto
                </label>

                <input
                    type="file"
                    id="imagem"
                    name="imagem"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>JPG, PNG ou WEBP — máximo 2 MB</small>

            </div>


            <div class="form-grupo">

                <label for="nome">Nome</label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($usuario['nome']) ?>"
                    required
                >

            </div>


            <div class="form-grupo">

                <label for="email">E-mail</label>

                <input
                    type="email"
                    id="email"
                    value="<?= htmlspecialchars($usuario['email']) ?>"
                    disabled
                >

            </div>


            <div class="form-grupo">
            <label for="telefone">Telefone</label>
            <input
                type="tel"
                id="telefone"
                name="telefone"
                placeholder="(14) 99999-9999"
                inputmode="numeric"
                maxlength="15"
                autocomplete="tel"
                required
                pattern="\(\d{2}\)\s\d{4,5}-\d{4}"
                title="Digite o telefone completo no formato (XX) XXXXX-XXXX">
            </div>



            <button type="submit" class="btn-salvar">
                Salvar alterações
            </button>

        </form>


        <?php if ($mensagem !== ""): ?>

            <p class="mensagem-conta">
                <?= htmlspecialchars($mensagem) ?>
            </p>

        <?php endif; ?>


        <a href="<?= $url_ini ?>index.php" class="voltar-conta">
            Voltar para o início
        </a>

    </div>

</main>

<script>
document.getElementById('imagem').addEventListener('change', function(event) {

    const arquivo = event.target.files[0];

    if (!arquivo) {
        return;
    }

    const tiposPermitidos = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!tiposPermitidos.includes(arquivo.type)) {
        alert('Escolha uma imagem JPG, PNG ou WEBP.');
        event.target.value = '';
        return;
    }

    if (arquivo.size > 2 * 1024 * 1024) {
        alert('A imagem deve ter no máximo 2 MB.');
        event.target.value = '';
        return;
    }

    const leitor = new FileReader();

    leitor.onload = function(e) {

        const preview = document.getElementById('preview-foto');

        if (preview.tagName === 'IMG') {

            preview.src = e.target.result;

        } else {

            const novaImagem = document.createElement('img');

            novaImagem.src = e.target.result;
            novaImagem.alt = 'Foto de perfil';
            novaImagem.className = 'imagem-perfil';
            novaImagem.id = 'preview-foto';

            preview.replaceWith(novaImagem);
        }
    };

    leitor.readAsDataURL(arquivo);
});
</script>

<?php include "_rodape.php"; ?>