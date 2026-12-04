<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/AnotacaoController.php";

$controller = new AnotacaoController();

$id_usuario = $_SESSION["usuario_id"];

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: ../video/listar.php");
    exit;
}

$id_anotacao = (int) $_GET["id"];

$anotacao = $controller->buscarPorIdEUsuario(
    $id_anotacao,
    $id_usuario
);

if (!$anotacao) {
    header("Location: ../video/listar.php");
    exit;
}

$id_video = $anotacao["id_video"];

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"] ?? "");
    $conteudo = trim($_POST["conteudo"] ?? "");

    if (!empty($titulo) && !empty($conteudo)) {

        $resultado = $controller->atualizar(
            $id_anotacao,
            $id_usuario,
            $titulo,
            $conteudo
        );

        if ($resultado) {
            header("Location: ../video/visualizar.php?id=" . $id_video);
            exit;
        }

        $mensagem = "Não foi possível atualizar a anotação.";

    } else {

        $mensagem = "Preencha o título e o conteúdo da anotação.";
    }
}

require_once "../template/header.php";

?>

<main class="container">

    <h1>Editar anotação</h1>

    <?php if (!empty($mensagem)): ?>

        <p>
            <?= htmlspecialchars($mensagem); ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <label for="titulo">
            Título:
        </label>

        <input
            type="text"
            id="titulo"
            name="titulo"
            value="<?= htmlspecialchars($anotacao["titulo"]); ?>"
            required
        >

        <label for="conteudo">
            Conteúdo:
        </label>

        <textarea
            id="conteudo"
            name="conteudo"
            rows="8"
            required
        ><?= htmlspecialchars($anotacao["conteudo"]); ?></textarea>

        <button type="submit">
            Salvar alterações
        </button>

    </form>

    <form action="../video/visualizar.php" method="GET">
        <input
            type="hidden"
            name="id"
            value="<?php echo (int) $id_video; ?>"
        >

        <button type="submit">
            Voltar para o vídeo
        </button>
    </form>

</main>

<?php require_once "../template/footer.php"; ?>