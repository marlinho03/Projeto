<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/VideoController.php";


// Somente administrador pode excluir vídeos

$ehAdministrador =
    isset($_SESSION["usuario_tipo"]) &&
    $_SESSION["usuario_tipo"] === "administrador";

if (!$ehAdministrador) {
    header("Location: listar.php");
    exit;
}


$controller = new VideoController();


// Valida o ID recebido

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id_video = (int) $_GET["id"];


// Busca o vídeo

$video = $controller->buscarPorId(
    $id_video
);

if (!$video) {
    header("Location: listar.php");
    exit;
}


// Processa a exclusão

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
     * Guarda o caminho antes do DELETE,
     * porque depois o registro deixa de existir.
     */
    $caminhoArquivo = $video["caminho_arquivo"] ?? "";

    $resultado = $controller->excluir(
        $id_video
    );

    if ($resultado) {

        /*
         * Só removemos arquivos que realmente
         * pertencem à pasta de uploads do NexusMedia.
         *
         * Isso evita tentar apagar caminhos antigos
         * ou dados fictícios como:
         * videos/gameplay-teste.mp4
         */
        $prefixoUpload =
            "/nexusmedia/uploads/videos/";

        if (
            !empty($caminhoArquivo) &&
            strpos(
                $caminhoArquivo,
                $prefixoUpload
            ) === 0
        ) {

            $nomeArquivo =
                basename($caminhoArquivo);

            $arquivoFisico =
                __DIR__ .
                "/../../uploads/videos/" .
                $nomeArquivo;

            if (is_file($arquivoFisico)) {

                unlink($arquivoFisico);
            }
        }

        header("Location: listar.php");
        exit;
    }

    $mensagem =
        "Não foi possível excluir o vídeo.";
}

require_once "../template/header.php";

?>


<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            !
        </span>

        <h1>Excluir vídeo</h1>

        <p>
            Esta ação removerá o vídeo do catálogo
            do NexusMedia.
        </p>

    </div>

</section>


<div class="form-pagina-container">

    <div class="form-pagina-card">


        <?php if (!empty($mensagem)): ?>

            <div class="mensagem-erro">

                <?php
                echo htmlspecialchars(
                    $mensagem
                );
                ?>

            </div>

        <?php endif; ?>


        <div class="exclusao-aviso">

            <strong>
                Tem certeza que deseja excluir este vídeo?
            </strong>

            <p>
                <?php
                echo htmlspecialchars(
                    $video["titulo"]
                );
                ?>
            </p>

        </div>


        <form method="POST">

            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-excluir-video"
                >
                    Sim, excluir
                </button>

                <a
                    href="listar.php"
                    class="botao-cancelar"
                >
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>


<p class="form-pagina-voltar">

    <a href="listar.php">
        ← Voltar para Vídeos
    </a>

</p>


<?php 
$tituloPagina = "Excluir Vídeo";
$cssPagina = "videos.css";

require_once "../template/header.php";
?>