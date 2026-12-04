<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/VideoController.php";
require_once __DIR__ . "/../../helper/VideoHelper.php";

$controller = new VideoController();


/* ========================================
   DADOS AUXILIARES
======================================== */

$categorias =
    $controller->listarCategorias();

$tiposConteudo =
    $controller->listarTiposConteudo();

$usuarios =
    $controller->listarUsuarios();


/* ========================================
   FILTROS
======================================== */

$id_categoria = 0;
$id_tipo_conteudo = 0;
$pesquisa = "";


if (isset($_GET["categoria"])) {

    $id_categoria =
        (int) $_GET["categoria"];
}


if (isset($_GET["tipo_conteudo"])) {

    $id_tipo_conteudo =
        (int) $_GET["tipo_conteudo"];
}


if (isset($_GET["pesquisa"])) {

    $pesquisa =
        trim($_GET["pesquisa"]);
}


/* ========================================
   LISTAGEM
======================================== */

$videos =
    $controller->listarComFiltros(
        $id_categoria,
        $id_tipo_conteudo,
        $pesquisa
    );


/* ========================================
   CATEGORIAS POR ID
======================================== */

$categoriasPorId = [];

foreach ($categorias as $categoria) {

    $categoriasPorId[
        $categoria["id_categoria"]
    ] =
        $categoria["nome"];
}


/* ========================================
   TIPOS POR ID
======================================== */

$tiposPorId = [];

foreach ($tiposConteudo as $tipo) {

    $tiposPorId[
        $tipo["id_tipo_conteudo"]
    ] =
        $tipo["nome"];
}


/* ========================================
   USUÁRIOS POR ID
======================================== */

$usuariosPorId = [];

foreach ($usuarios as $usuario) {

    $usuariosPorId[
        $usuario["id_usuario"]
    ] =
        $usuario["nome"];
}


require_once "../template/header.php";

?>


<!-- =====================================
     CABEÇALHO
====================================== -->

<section class="videos-cabecalho">

    <div>

        <h1>
            Explorar vídeos
        </h1>

        <p>
            Encontre conteúdos por título,
            categoria ou tipo de conteúdo.
        </p>

    </div>


    <a
        href="cadastrar.php"
        class="botao-principal"
    >
        + Cadastrar vídeo
    </a>

</section>


<!-- =====================================
     FILTROS
====================================== -->

<section class="filtros-videos">

    <form method="GET">


        <!-- PESQUISA -->

        <div class="campo-pesquisa">

            <label for="pesquisa">
                Pesquisar por título
            </label>

            <input
                type="text"
                id="pesquisa"
                name="pesquisa"
                value="<?php
                echo htmlspecialchars(
                    $pesquisa
                );
                ?>"
                placeholder="Digite o título do vídeo"
            >

        </div>


        <!-- CATEGORIA -->

        <div class="campo-filtro">

            <label for="categoria">
                Categoria
            </label>

            <select
                id="categoria"
                name="categoria"
            >

                <option value="0">
                    Todas as categorias
                </option>


                <?php foreach (
                    $categorias
                    as $categoria
                ): ?>

                    <option
                        value="<?php
                        echo (int)
                            $categoria[
                                "id_categoria"
                            ];
                        ?>"

                        <?php

                        if (
                            $id_categoria ===
                            (int)
                            $categoria[
                                "id_categoria"
                            ]
                        ) {

                            echo "selected";
                        }

                        ?>
                    >

                        <?php
                        echo htmlspecialchars(
                            $categoria["nome"]
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- TIPO DE CONTEÚDO -->

        <div class="campo-filtro">

            <label for="tipo_conteudo">
                Tipo de conteúdo
            </label>

            <select
                id="tipo_conteudo"
                name="tipo_conteudo"
            >

                <option value="0">
                    Todos os tipos
                </option>


                <?php foreach (
                    $tiposConteudo
                    as $tipo
                ): ?>

                    <option
                        value="<?php
                        echo (int)
                            $tipo[
                                "id_tipo_conteudo"
                            ];
                        ?>"

                        <?php

                        if (
                            $id_tipo_conteudo ===
                            (int)
                            $tipo[
                                "id_tipo_conteudo"
                            ]
                        ) {

                            echo "selected";
                        }

                        ?>
                    >

                        <?php
                        echo htmlspecialchars(
                            $tipo["nome"]
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- BOTÃO -->

        <div class="campo-botao">

            <button type="submit">
                Filtrar
            </button>

        </div>

    </form>

</section>


<!-- =====================================
     RESULTADOS
====================================== -->

<?php if (empty($videos)): ?>


    <div class="estado-vazio">

        <h2>
            Nenhum vídeo encontrado
        </h2>


        <?php if (
            $id_categoria > 0 ||
            $id_tipo_conteudo > 0 ||
            !empty($pesquisa)
        ): ?>

            <p>
                Tente modificar a pesquisa
                ou os filtros selecionados.
            </p>

        <?php else: ?>

            <p>
                Ainda não existem vídeos cadastrados.
            </p>

        <?php endif; ?>

    </div>


<?php else: ?>


    <div class="resultado-videos">

        <p>

            <?php
            echo count($videos);
            ?>

            vídeo(s) encontrado(s)

        </p>

    </div>


    <div class="grade-videos">


        <?php foreach ($videos as $video): ?>


            <?php

            /* =============================
               PERMISSÕES
            ============================== */

            $ehAdministrador =
                isset(
                    $_SESSION["usuario_tipo"]
                ) &&
                $_SESSION["usuario_tipo"]
                    === "administrador";


            $ehProprietario =
                isset(
                    $_SESSION["usuario_id"]
                ) &&
                (int)
                $video["id_usuario"]
                    ===
                (int)
                $_SESSION["usuario_id"];


            $podeEditar =
                $ehAdministrador ||
                $ehProprietario;


            $podeExcluir =
                $ehAdministrador;


            /* =============================
               THUMBNAIL
            ============================== */

            $thumbnailVideo =
                obterThumbnailYoutube(
                    $video["url_video"]
                    ?? ""
                );

            ?>


            <article class="video-card">


                <!-- =========================
                     CAPA
                ========================== -->

                <div class="video-card-capa">


                    <?php if (
                        !empty($thumbnailVideo)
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


                <!-- =========================
                     CONTEÚDO
                ========================== -->

                <div class="video-card-conteudo">


                    <!-- TÍTULO -->

                    <h2>

                        <?php
                        echo htmlspecialchars(
                            $video["titulo"]
                        );
                        ?>

                    </h2>


                    <!-- TAGS -->

                    <div class="video-card-tags">

                        <span>

                            <?php
                            echo htmlspecialchars(
                                $categoriasPorId[
                                    $video[
                                        "id_categoria"
                                    ]
                                ]
                                ?? "Sem categoria"
                            );
                            ?>

                        </span>


                        <span>

                            <?php
                            echo htmlspecialchars(
                                $tiposPorId[
                                    $video[
                                        "id_tipo_conteudo"
                                    ]
                                ]
                                ?? "Sem tipo"
                            );
                            ?>

                        </span>

                    </div>


                    <!-- DESCRIÇÃO -->

                    <?php if (
                        !empty(
                            $video["descricao"]
                        )
                    ): ?>

                        <p class="video-card-descricao">

                            <?php
                            echo htmlspecialchars(
                                $video[
                                    "descricao"
                                ]
                            );
                            ?>

                        </p>

                    <?php endif; ?>


                    <!-- META -->

                    <div class="video-card-meta">


                        <!-- DURAÇÃO -->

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


                        <!-- VISUALIZAÇÕES -->

                        <span>

                            <?php
                            echo (int)
                                $video[
                                    "visualizacoes"
                                ];
                            ?>

                            visualizações

                        </span>

                    </div>


                    <!-- =====================
                         AÇÕES
                    ====================== -->

                    <div class="video-card-acoes">


                        <!-- ASSISTIR -->

                        <form
                            action="visualizar.php"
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


                        <!-- EDITAR -->

                        <?php if (
                            $podeEditar
                        ): ?>

                            <form
                                action="editar.php"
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
                                    class="botao-secundario"
                                >
                                    Editar
                                </button>

                            </form>

                        <?php endif; ?>


                        <!-- EXCLUIR -->

                        <?php if (
                            $podeExcluir
                        ): ?>

                            <form
                                action="excluir.php"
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
                                    class="botao-excluir-video"
                                >
                                    Excluir
                                </button>

                            </form>

                        <?php endif; ?>


                    </div>

                </div>

            </article>

        <?php endforeach; ?>


    </div>


<?php endif; ?>


<?php
$tituloPagina = "Explorar Vídeos";
$cssPagina = "videos.css";

require_once "../template/header.php";
?>