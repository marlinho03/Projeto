<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";

$playlistController =
    new PlaylistController();

$id_usuario =
    (int) $_SESSION["usuario_id"];


/* ========================================
   VALIDAR ID
======================================== */

if (
    !isset($_GET["id"]) ||
    empty($_GET["id"])
) {

    header("Location: listar.php");
    exit;
}

$id_playlist =
    (int) $_GET["id"];


/* ========================================
   BUSCAR PLAYLIST DO USUÁRIO
======================================== */

$playlist =
    $playlistController
        ->buscarPorIdEUsuario(
            $id_playlist,
            $id_usuario
        );


/*
 * Impede excluir playlist
 * pertencente a outra conta.
 */
if (!$playlist) {

    header("Location: listar.php");
    exit;
}


$mensagem = "";


/* ========================================
   EXCLUIR
======================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $resultado =
        $playlistController->excluir(
            $id_playlist,
            $id_usuario
        );


    if ($resultado) {

        header("Location: listar.php");
        exit;

    } else {

        $mensagem =
            "Não foi possível excluir a playlist.";
    }
}


require_once "../template/header.php";

?>


<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            !
        </span>

        <h1>
            Excluir playlist
        </h1>

        <p>
            Esta ação removerá a playlist,
            mas não excluirá os vídeos do NexusMedia.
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
                Tem certeza que deseja excluir esta playlist?
            </strong>

            <p>

                <?php
                echo htmlspecialchars(
                    $playlist["nome"]
                );
                ?>

            </p>

            <?php if (
                !empty($playlist["descricao"])
            ): ?>

                <small>

                    <?php
                    echo htmlspecialchars(
                        $playlist["descricao"]
                    );
                    ?>

                </small>

            <?php endif; ?>

        </div>


        <form method="POST">

            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-excluir-playlist"
                >
                    Sim, excluir playlist
                </button>

                <a
                    href="visualizar.php?id=<?php
                    echo $id_playlist;
                    ?>"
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
        ← Voltar para Minhas Playlists
    </a>

</p>


<?php

$tituloPagina = "Excluir Playlist";
$cssPagina = "playlists.css";

require_once "../template/header.php";

?>