<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";

$playlistController =
    new PlaylistController();

$id_usuario =
    (int) $_SESSION["usuario_id"];


/* ========================================
   LISTAR PLAYLISTS DO USUÁRIO
======================================== */

$playlists =
    $playlistController->listarPorUsuario(
        $id_usuario
    );


require_once "../template/header.php";

?>


<!-- =====================================
     CABEÇALHO
====================================== -->

<section class="playlists-cabecalho">

    <div>

        <span class="playlists-icone">
            ▤
        </span>

        <h1>
            Minhas Playlists
        </h1>

        <p>
            Organize seus vídeos em coleções
            personalizadas.
        </p>

    </div>


    <a
        href="cadastrar.php"
        class="botao-principal"
    >
        + Nova playlist
    </a>

</section>


<!-- =====================================
     CONTEÚDO
====================================== -->

<?php if (empty($playlists)): ?>


    <!-- ESTADO VAZIO -->

    <div class="estado-vazio playlist-vazio">

        <span class="playlist-vazio-icone">
            ▤
        </span>

        <h2>
            Nenhuma playlist criada
        </h2>

        <p>
            Crie sua primeira playlist para
            organizar os vídeos que deseja
            assistir novamente.
        </p>


        <a
            href="cadastrar.php"
            class="botao-principal"
        >
            Criar minha primeira playlist
        </a>

    </div>


<?php else: ?>


    <!-- QUANTIDADE -->

    <div class="playlists-resultado">

        <p>

            <?php
            echo count($playlists);
            ?>

            playlist(s)

        </p>

    </div>


    <!-- GRADE -->

    <div class="grade-playlists">


        <?php foreach (
            $playlists
            as $playlist
        ): ?>


            <article class="playlist-card">


                <!-- TOPO -->

                <div class="playlist-card-topo">

                    <div class="playlist-card-icone">
                        ▤
                    </div>


                    <span class="playlist-total-videos">

                        <?php

                        $totalVideos =
                            (int) (
                                $playlist[
                                    "total_videos"
                                ]
                                ?? 0
                            );

                        echo $totalVideos;

                        ?>

                        <?php
                        echo $totalVideos === 1
                            ? "vídeo"
                            : "vídeos";
                        ?>

                    </span>

                </div>


                <!-- NOME -->

                <h2>

                    <?php
                    echo htmlspecialchars(
                        $playlist["nome"]
                    );
                    ?>

                </h2>


                <!-- DESCRIÇÃO -->

                <?php if (
                    !empty(
                        $playlist["descricao"]
                    )
                ): ?>

                    <p class="playlist-card-descricao">

                        <?php
                        echo htmlspecialchars(
                            $playlist[
                                "descricao"
                            ]
                        );
                        ?>

                    </p>

                <?php else: ?>

                    <p
                        class="
                            playlist-card-descricao
                            playlist-sem-descricao
                        "
                    >
                        Sem descrição.
                    </p>

                <?php endif; ?>


                <!-- DATA -->

                <small class="playlist-data">

                    Criada em:

                    <?php
                    echo htmlspecialchars(
                        $playlist[
                            "data_criacao"
                        ]
                    );
                    ?>

                </small>


                <!-- AÇÕES -->

                <div class="playlist-acoes">


                    <!-- ABRIR -->

                    <form
                        action="visualizar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int)
                                $playlist[
                                    "id_playlist"
                                ];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-assistir"
                        >
                            Abrir
                        </button>

                    </form>


                    <!-- EDITAR -->

                    <form
                        action="editar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int)
                                $playlist[
                                    "id_playlist"
                                ];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-secundario"
                        >
                            Editar
                        </button>

                    </form>

                    <form
                        action="excluir.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int)
                                $playlist["id_playlist"];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-excluir-playlist"
                        >
                            Excluir
                        </button>

                    </form>


                </div>

            </article>


        <?php endforeach; ?>


    </div>


<?php endif; ?>


<!-- =====================================
     VOLTAR
====================================== -->

<p class="playlists-voltar">

    <a href="../video/listar.php">
        ← Voltar para Vídeos
    </a>

</p>


<?php

$tituloPagina = "Minhas Playlists";
$cssPagina = "playlists.css";

require_once "../template/footer.php";

?>