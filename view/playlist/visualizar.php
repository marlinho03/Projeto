<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";
require_once __DIR__ . "/../../helper/VideoHelper.php";

$playlistController =
    new PlaylistController();

$id_usuario =
    (int) $_SESSION["usuario_id"];


/* ========================================
   ID DA PLAYLIST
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
 * Impede acessar playlist de outro usuário
 * apenas alterando o ID na URL.
 */
if (!$playlist) {

    header("Location: listar.php");
    exit;
}


/* ========================================
   REMOVER VÍDEO
======================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["remover_video"])
) {

    $id_video =
        (int) (
            $_POST["id_video"]
            ?? 0
        );


    if ($id_video > 0) {

        $playlistController->removerVideo(
            $id_playlist,
            $id_video,
            $id_usuario
        );
    }


    header(
        "Location: visualizar.php?id="
        . $id_playlist
    );

    exit;
}


/* ========================================
   LISTAR VÍDEOS
======================================== */

$videos =
    $playlistController->listarVideos(
        $id_playlist,
        $id_usuario
    );


require_once "../template/header.php";

?>


<!-- =====================================
     CABEÇALHO DA PLAYLIST
====================================== -->

<section class="playlist-visualizar-cabecalho">

    <div>

        <span class="playlists-icone">
            ▤
        </span>

        <h1>

            <?php
            echo htmlspecialchars(
                $playlist["nome"]
            );
            ?>

        </h1>


        <?php if (
            !empty(
                $playlist["descricao"]
            )
        ): ?>

            <p>

                <?php
                echo htmlspecialchars(
                    $playlist["descricao"]
                );
                ?>

            </p>

        <?php endif; ?>

    </div>


    <div class="playlist-visualizar-acoes">

        <!-- EDITAR PLAYLIST -->

        <form
            action="editar.php"
            method="GET"
        >

            <input
                type="hidden"
                name="id"
                value="<?php
                echo $id_playlist;
                ?>"
            >

            <button
                type="submit"
                class="botao-secundario"
            >
                Editar playlist
            </button>

        </form>

        <!-- EXCLUIR PLAYLIST -->

        <form
            action="excluir.php"
            method="GET"
        >

            <input
                type="hidden"
                name="id"
                value="<?php
                echo $id_playlist;
                ?>"
            >

            <button
                type="submit"
                class="botao-excluir-playlist"
            >
                Excluir playlist
            </button>

        </form>

    </div>

</section>


<!-- =====================================
     INFORMAÇÕES
====================================== -->

<div class="playlist-resumo">

    <span>

        <?php

        $totalVideos =
            count($videos);

        echo $totalVideos;

        ?>

        <?php
        echo $totalVideos === 1
            ? "vídeo"
            : "vídeos";
        ?>

    </span>


    <span>

        Criada em:

        <?php
        echo htmlspecialchars(
            $playlist["data_criacao"]
        );
        ?>

    </span>

</div>


<!-- =====================================
     VÍDEOS
====================================== -->

<?php if (empty($videos)): ?>


    <div class="estado-vazio playlist-vazio">

        <span class="playlist-vazio-icone">
            ▶
        </span>

        <h2>
            Esta playlist ainda está vazia
        </h2>

        <p>
            Explore os vídeos do NexusMedia
            e adicione conteúdos a esta playlist.
        </p>


        <a
            href="../video/listar.php"
            class="botao-principal"
        >
            Explorar vídeos
        </a>

    </div>


<?php else: ?>


    <div class="grade-playlist-videos">


        <?php foreach (
            $videos
            as $video
        ): ?>


            <?php

            $thumbnailVideo =
                obterThumbnailYoutube(
                    $video["url_video"]
                    ?? ""
                );

            ?>


            <article class="playlist-video-card">


                <!-- CAPA -->

                <div class="video-card-capa">


                    <?php if (
                        !empty(
                            $thumbnailVideo
                        )
                    ): ?>

                        <img
                            src="<?php
                            echo htmlspecialchars(
                                $thumbnailVideo
                            );
                            ?>"
                            alt=""
                            class="video-card-thumbnail"
                            loading="lazy"
                        >

                    <?php endif; ?>


                    <div class="video-card-play">
                        ▶
                    </div>

                </div>


                <!-- CONTEÚDO -->

                <div class="playlist-video-conteudo">


                    <h2>

                        <?php
                        echo htmlspecialchars(
                            $video["titulo"]
                        );
                        ?>

                    </h2>


                    <?php if (
                        !empty(
                            $video["descricao"]
                        )
                    ): ?>

                        <p>

                            <?php
                            echo htmlspecialchars(
                                $video[
                                    "descricao"
                                ]
                            );
                            ?>

                        </p>

                    <?php endif; ?>


                    <div class="playlist-video-meta">

                        <span>

                            <?php
                            echo htmlspecialchars(
                                formatarDuracao(
                                    $video[
                                        "duracao"
                                    ]
                                    ?? 0
                                )
                            );
                            ?>

                        </span>


                        <span>

                            Adicionado em:

                            <?php
                            echo htmlspecialchars(
                                $video[
                                    "data_adicao"
                                ]
                            );
                            ?>

                        </span>

                    </div>


                    <!-- AÇÕES -->

                    <div class="playlist-video-acoes">


                        <!-- ASSISTIR -->

                        <form
                            action="../video/visualizar.php"
                            method="GET"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?php
                                echo (int)
                                    $video[
                                        "id_video"
                                    ];
                                ?>"
                            >

                            <button
                                type="submit"
                                class="botao-assistir"
                            >
                                ▶ Assistir
                            </button>

                        </form>


                        <!-- REMOVER -->

                        <form
                            method="POST"
                            data-confirmar="Deseja remover este vídeo da playlist?"
                        >

                            <input
                                type="hidden"
                                name="id_video"
                                value="<?php
                                echo (int)
                                    $video[
                                        "id_video"
                                    ];
                                ?>"
                            >

                            <button
                                type="submit"
                                name="remover_video"
                                class="botao-remover-playlist"
                            >
                                Remover
                            </button>

                        </form>


                    </div>

                </div>

            </article>


        <?php endforeach; ?>


    </div>


<?php endif; ?>


<!-- =====================================
     VOLTAR
====================================== -->

<p class="playlists-voltar">

    <a href="listar.php">
        ← Voltar para Minhas Playlists
    </a>

</p>


<?php

$tituloPagina = $playlist["nome"];
$cssPagina = "playlists.css";

require_once "../template/header.php";

?>