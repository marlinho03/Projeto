<?php

require_once __DIR__ . "/../../config/admin.php";

require_once __DIR__ . "/../../controller/TipoConteudoController.php";

$controller = new TipoConteudoController();

$id = $_GET["id"] ?? null;

if (!$id) {
    die("ID do tipo de conteúdo não informado.");
}

$tipoConteudo = $controller->buscarPorId($id);

if (!$tipoConteudo) {
    die("Tipo de conteúdo não encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $resultado = $controller->excluir($id);

    if ($resultado) {
        header("Location: listar.php");
        exit;
    } else {
        die("Erro ao excluir o tipo de conteúdo.");
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Excluir Tipo de Conteúdo - NexusMedia</title>
</head>

<body>

    <h1>Excluir Tipo de Conteúdo</h1>

    <p>
        Tem certeza que deseja excluir o tipo de conteúdo
        <strong>
            <?php echo htmlspecialchars($tipoConteudo["nome"]); ?>
        </strong>?
    </p>

    <p>
        Descrição:
        <?php echo htmlspecialchars($tipoConteudo["descricao"]); ?>
    </p>

    <form method="POST">

        <button type="submit">
            Sim, excluir
        </button>

        <a href="listar.php">
            Cancelar
        </a>

    </form>

</body>

</html>

<?php $tituloPagina = "Excluir Tipo de Conteúdo";
$cssPagina = "administracao.css";

require_once "../template/header.php";
?>
