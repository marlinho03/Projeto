<?php

require_once __DIR__ . "/../../config/auth.php";

require_once __DIR__ . "/../../controller/VideoController.php";
require_once __DIR__ . "/../../controller/AnotacaoController.php";
require_once __DIR__ . "/../../controller/FavoritoController.php";
require_once __DIR__ . "/../../controller/HistoricoController.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";

require_once __DIR__ . "/../../helper/VideoHelper.php";


/* ========================================
   CONTROLLERS
======================================== */

$controller =
    new VideoController();

$anotacaoController =
    new AnotacaoController();

$favoritoController =
    new FavoritoController();

$historicoController =
    new HistoricoController();

$playlistController =
    new PlaylistController();



/* ========================================
   ID DO VÍDEO
======================================== */



if (
    !isset($_GET["id"]) ||
    empty($_GET["id"])
) {

    header("Location: listar.php");
    exit;
}

$id_video =
    (int) $_GET["id"];


/* ========================================
   BUSCAR VÍDEO
======================================== */

$video =
    $controller->buscarPorId(
        $id_video
    );

$videosRelacionados =
    $controller->listarRelacionados(
        $video["id_video"],
        $video["id_categoria"],
        $video["id_tipo_conteudo"],
        3
    );

if (!$video) {

    header("Location: listar.php");
    exit;
}


/* ========================================
   USUÁRIO LOGADO
======================================== */

$id_usuario =
    (int) $_SESSION["usuario_id"];


/* ========================================
   PLAYLISTS DO USUÁRIO
======================================== */

$playlists =
    $playlistController->listarPorUsuario(
        $id_usuario
    );

$mensagemPlaylist = "";
$playlistSucesso = false;


/* ========================================
   HISTÓRICO
======================================== */

$historicoController->registrar(
    $id_usuario,
    $id_video
);


/* ========================================
   FAVORITO
======================================== */

$favoritado =
    $favoritoController->verificarFavorito(
        $id_usuario,
        $id_video
    );


/* ========================================
   ANOTAÇÕES
======================================== */

$mensagemAnotacao = "";


/* ========================================
   SALVAR ANOTAÇÃO
======================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["salvar_anotacao"])
) {

    $tituloAnotacao =
        trim(
            $_POST["titulo_anotacao"]
            ?? ""
        );

    $conteudoAnotacao =
        trim(
            $_POST["conteudo_anotacao"]
            ?? ""
        );


    if (
        !empty($tituloAnotacao) &&
        !empty($conteudoAnotacao)
    ) {

        $timestampVideo = (int) (
            $_POST["timestamp_video"]
            ?? 0
        );

        $resultado =
            $anotacaoController->cadastrar(
                $id_usuario,
                $id_video,
                $tituloAnotacao,
                $conteudoAnotacao,
                $timestampVideo
            );


        if ($resultado) {

            header(
                "Location: visualizar.php?id="
                . $id_video
            );

            exit;
        }


        $mensagemAnotacao =
            "Não foi possível salvar a anotação.";

    } else {

        $mensagemAnotacao =
            "Preencha o título e o conteúdo da anotação.";
    }
}


/* ========================================
   FAVORITAR / DESFAVORITAR
======================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["acao_favorito"])
) {

    $acaoFavorito =
        $_POST["acao_favorito"];


    if (
        $acaoFavorito === "adicionar"
    ) {

        $favoritoController->favoritar(
            $id_usuario,
            $id_video
        );

    } elseif (
        $acaoFavorito === "remover"
    ) {

        $favoritoController->remover(
            $id_usuario,
            $id_video
        );
    }


    header(
        "Location: visualizar.php?id="
        . $id_video
    );

    exit;
}


/* ========================================
   ADICIONAR À PLAYLIST
======================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["adicionar_playlist"])
) {

    $id_playlist =
        (int) (
            $_POST["id_playlist"]
            ?? 0
        );


    if ($id_playlist <= 0) {

        $mensagemPlaylist =
            "Selecione uma playlist.";

    } else {

        $resultado =
            $playlistController->adicionarVideo(
                $id_playlist,
                $id_video,
                $id_usuario
            );


        if ($resultado) {

            header(
                "Location: visualizar.php?id="
                . $id_video
                . "&playlist=adicionado"
            );

            exit;

        } else {

            $mensagemPlaylist =
                "Este vídeo já está na playlist ou a playlist selecionada não está disponível.";
        }
    }
}


/* ========================================
   MENSAGEM DE PLAYLIST
======================================== */

if (
    isset($_GET["playlist"]) &&
    $_GET["playlist"] === "adicionado"
) {

    $mensagemPlaylist =
        "Vídeo adicionado à playlist com sucesso!";

    $playlistSucesso = true;
}


/* ========================================
   LISTAR ANOTAÇÕES
======================================== */

$anotacoes =
    $anotacaoController
        ->listarPorUsuarioEVideo(
            $id_usuario,
            $id_video
        );


/* ========================================
   DADOS DO PLAYER
======================================== */

$urlVideo =
    $video["url_video"]
    ?? "";

$caminhoVideo =
    $video["caminho_arquivo"]
    ?? "";


/* YouTube centralizado no Helper */

$videoIdYoutube =
    obterIdYoutube(
        $urlVideo
    );


/* ========================================
   DURAÇÃO
======================================== */

$duracaoFormatada =
    formatarDuracao(
        $video["duracao"]
        ?? 0
    );

$tituloPagina =
    $video["titulo"];

$cssPagina =
    "player.css";

require_once "../template/header.php";

?>


<!-- =====================================
     CABEÇALHO DO VÍDEO
====================================== -->

<section class="video-visualizacao-cabecalho">

    <div>

        <h1>
            <?php
            echo htmlspecialchars(
                $video["titulo"]
            );
            ?>
        </h1>


        <div class="video-visualizacao-meta">

            <span>
                <?php
                echo htmlspecialchars(
                    $duracaoFormatada
                );
                ?>
            </span>

            <span>
                <?php
                echo (int) (
                    $video["visualizacoes"]
                    ?? 0
                );
                ?>
                visualizações
            </span>

        </div>

    </div>


    <!-- FAVORITO -->

    <form
        method="POST"
        class="favorito-form"
    >

        <?php if ($favoritado): ?>

            <button
                type="submit"
                name="acao_favorito"
                value="remover"
            >
                ★ Remover dos favoritos
            </button>

        <?php else: ?>

            <button
                type="submit"
                name="acao_favorito"
                value="adicionar"
            >
                ☆ Adicionar aos favoritos
            </button>

        <?php endif; ?>

    </form>

</section>


<!-- =====================================
     ADICIONAR À PLAYLIST
====================================== -->

<section class="adicionar-playlist">

    <div class="adicionar-playlist-cabecalho">

        <div>

            <h3>
                Adicionar à playlist
            </h3>

            <p>
                Salve este vídeo em uma das
                suas coleções.
            </p>

        </div>

    </div>


    <?php if (!empty($mensagemPlaylist)): ?>

        <div
            class="<?php
            echo $playlistSucesso
                ? "mensagem-playlist"
                : "mensagem-erro";
            ?>"
        >

            <?php
            echo htmlspecialchars(
                $mensagemPlaylist
            );
            ?>

        </div>

    <?php endif; ?>


    <?php if (empty($playlists)): ?>


        <div class="playlist-sem-listas">

            <p>
                Você ainda não possui playlists.
            </p>

            <a
                href="../playlist/cadastrar.php"
                class="botao-secundario"
            >
                + Criar playlist
            </a>

        </div>


    <?php else: ?>


        <form method="POST">

            <select
                name="id_playlist"
                aria-label="Selecionar playlist"
                required
            >

                <option value="">
                    Selecione uma playlist
                </option>


                <?php foreach (
                    $playlists
                    as $playlist
                ): ?>

                    <option
                        value="<?php
                        echo (int)
                            $playlist[
                                "id_playlist"
                            ];
                        ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $playlist["nome"]
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <button
                type="submit"
                name="adicionar_playlist"
                class="botao-principal-form"
            >
                + Adicionar
            </button>

        </form>


        <a
            href="../playlist/listar.php"
            class="adicionar-playlist-link"
        >
            Ver minhas playlists
        </a>


    <?php endif; ?>

</section>


<!-- =====================================
     PLAYER + ANOTAÇÕES
====================================== -->

<div class="ambiente-video">


    <!-- PLAYER -->

    <div class="area-video">

        <div class="video-player">


            <?php if (!empty($urlVideo)): ?>


                <!-- YOUTUBE -->

                <?php if (!empty($videoIdYoutube)): ?>

                    <iframe
                        src="<?php
                        echo htmlspecialchars(
                            "https://www.youtube.com/embed/"
                            . rawurlencode(
                                $videoIdYoutube
                            ),
                            ENT_QUOTES,
                            "UTF-8"
                        );
                        ?>"
                        title="Player de vídeo"
                        allowfullscreen
                    ></iframe>


                <?php else: ?>

                    <div class="estado-vazio">

                        <p>
                            URL de vídeo não suportada.
                        </p>

                    </div>

                <?php endif; ?>


            <?php elseif (
                !empty($caminhoVideo)
            ): ?>


                <!-- VÍDEO LOCAL -->

                <video
                id="videoPlayer"
                controls
                preload="metadata"
                    src="<?php
                    echo htmlspecialchars(
                        $caminhoVideo,
                        ENT_QUOTES,
                        "UTF-8"
                    );
                    ?>"
                >

                    Seu navegador não suporta
                    reprodução de vídeo.

                </video>


            <?php else: ?>


                <!-- SEM VÍDEO -->

                <div class="estado-vazio">

                    <p>
                        Nenhum vídeo disponível.
                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>


    <!-- =================================
         FORMULÁRIO DE ANOTAÇÃO
    ================================== -->

    <section class="anotacoes">

        <h2>
            Anotações
        </h2>


        <?php if (
            !empty($mensagemAnotacao)
        ): ?>

            <div class="mensagem-erro">

                <?php
                echo htmlspecialchars(
                    $mensagemAnotacao
                );
                ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <label for="titulo_anotacao">
                Título
            </label>

            <input
                type="text"
                id="titulo_anotacao"
                name="titulo_anotacao"
                placeholder="Título da anotação"
                required
            >


            <label for="conteudo_anotacao">
                Anotação
            </label>

            <textarea
                id="conteudo_anotacao"
                name="conteudo_anotacao"
                rows="6"
                placeholder="Escreva suas ideias sobre este vídeo..."
                required
            ></textarea>


            <button
                type="submit"
                name="salvar_anotacao"
            >
                Salvar anotação
            </button>

            <div class="anotacao-timestamp">

                <span>
                    Momento do vídeo:
                </span>

                <strong id="timestamp_exibicao">
                    00:00:00
                </strong>

            </div>

            <input
                type="hidden"
                id="timestamp_video"
                name="timestamp_video"
                value="0"
            >

        </form>

    </section>

</div>


<!-- =====================================
     DESCRIÇÃO
====================================== -->

<?php if (
    !empty($video["descricao"])
): ?>

    <section class="video-descricao">

        <h2>
            Descrição
        </h2>

        <p>

            <?php
            echo nl2br(
                htmlspecialchars(
                    $video["descricao"]
                )
            );
            ?>

        </p>

    </section>

<?php endif; ?>

<?php if (!empty($videosRelacionados)): ?>

<section class="videos-relacionados">

    <h2>
        Vídeos relacionados
    </h2>

    <div class="grade-videos-relacionados">

        <?php foreach (
            $videosRelacionados
            as $relacionado
        ): ?>

            <?php

            $thumbnailVideo =
                obterThumbnailYoutube(
                    $relacionado["url_video"]
                    ?? ""
                );

            ?>

            <article
                class="video-relacionado-card"
            >

                <div
                    class="video-card-capa"
                >

                    <?php if (!empty($thumbnailVideo)): ?>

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


                <div
                    class="video-relacionado-conteudo"
                >

                    <h3>

                        <?php
                        echo htmlspecialchars(
                            $relacionado[
                                "titulo"
                            ]
                        );
                        ?>

                    </h3>

                    <p>

                        <?php
                        echo htmlspecialchars(
                            formatarDuracao(
                                $relacionado[
                                    "duracao"
                                ] ?? 0
                            )
                        );
                        ?>

                    </p>

                    <a
                        href="visualizar.php?id=<?php
                        echo (int)
                            $relacionado[
                                "id_video"
                            ];
                        ?>"
                        class="botao-assistir"
                    >

                        Assistir

                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<?php endif; ?>

<!-- =====================================
     ANOTAÇÕES SALVAS
====================================== -->

<section class="lista-anotacoes">

    <h2>
        Anotações deste vídeo
    </h2>


    <?php if (empty($anotacoes)): ?>

        <div class="estado-vazio">

            <p>
                Você ainda não possui
                anotações para este vídeo.
            </p>

        </div>


    <?php else: ?>


        <?php foreach (
            $anotacoes
            as $anotacao
        ): ?>


            <article class="anotacao-item">


                <!-- TIMESTAMP -->
                <?php if (
                    !empty($anotacao["timestamp_video"])
                ): ?>

                    <a
                        href="#"
                        class="timestamp-link"
                        data-time="<?php
                        echo (int)
                            $anotacao["timestamp_video"];
                        ?>"
                    >
                        🕒
                        <?php
                        echo gmdate(
                            "H:i:s",
                            (int)
                            $anotacao["timestamp_video"]
                        );
                        ?>
                    </a>

                <?php endif; ?>

                <!-- TÍTULO -->
                <h4>
                    <?php
                    echo htmlspecialchars(
                        $anotacao["titulo"]
                    );
                    ?>
                </h4>


                <!-- CONTEÚDO -->

                <p>

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $anotacao[
                                "conteudo"
                            ]
                        )
                    );
                    ?>

                </p>


                <!-- DATA -->

                <small>

                    Criada em:

                    <?php
                    echo htmlspecialchars(
                        $anotacao[
                            "data_criacao"
                        ]
                    );
                    ?>

                </small>


                <!-- AÇÕES -->

                <div class="acoes-anotacao">


                    <!-- EDITAR -->

                    <form
                        action="../anotacao/editar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int)
                                $anotacao[
                                    "id_anotacao"
                                ];
                            ?>"
                        >

                        <button type="submit">
                            Editar
                        </button>

                    </form>


                    <!-- EXCLUIR -->

                    <form
                        action="../anotacao/excluir.php"
                        method="POST"
                        data-confirmar="Deseja realmente excluir esta anotação?"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int)
                                $anotacao[
                                    "id_anotacao"
                                ];
                            ?>"
                        >

                        <button type="submit">
                            Excluir
                        </button>

                    </form>


                </div>

            </article>


        <?php endforeach; ?>


    <?php endif; ?>


</section>





<!-- =====================================
     VOLTAR
====================================== -->

<p class="form-pagina-voltar">

    <a href="listar.php">
        ← Voltar para Vídeos
    </a>

</p>


