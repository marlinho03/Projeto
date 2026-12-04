<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/VideoController.php";
require_once __DIR__ . "/../../lib/getid3/getid3/getid3.php";

$controller = new VideoController();

$categorias = $controller->listarCategorias();
$tiposConteudo = $controller->listarTiposConteudo();

$mensagem = "";


/* ========================================
   CADASTRO
======================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_categoria =
        $_POST["id_categoria"] ?? "";

    $id_tipo_conteudo =
        $_POST["id_tipo_conteudo"] ?? "";

    /*
     * O proprietário é sempre
     * o usuário que está logado.
     */
    $id_usuario =
        (int) $_SESSION["usuario_id"];

    $titulo =
        trim($_POST["titulo"] ?? "");

    $descricao =
        trim($_POST["descricao"] ?? "");

    $origem_video =
        $_POST["origem_video"] ?? "internet";


    /*
     * A duração não é mais informada
     * manualmente pelo usuário.
     */
    $duracao = 0;

    $url_video = "";
    $caminho_arquivo = "";

    $arquivoMovido = false;
    $caminhoFisicoArquivo = "";


    /* ====================================
       VÍDEO DA INTERNET
    ==================================== */

    if ($origem_video === "internet") {

        $url_video =
            trim($_POST["url_video"] ?? "");


        if (empty($url_video)) {

            $mensagem =
                "Informe a URL do vídeo.";

        } elseif (
            !filter_var(
                $url_video,
                FILTER_VALIDATE_URL
            )
        ) {

            $mensagem =
                "Informe uma URL de vídeo válida.";
        }


        /*
         * Por enquanto a duração de vídeos
         * externos fica 0.
         *
         * Depois poderemos obter essa informação
         * utilizando uma API externa.
         */
        $duracao = 0;
    }


    /* ====================================
       VÍDEO DO COMPUTADOR
    ==================================== */

    if (
        $origem_video === "local" &&
        empty($mensagem)
    ) {

        if (
            !isset($_FILES["arquivo_video"]) ||
            $_FILES["arquivo_video"]["error"]
                === UPLOAD_ERR_NO_FILE
        ) {

            $mensagem =
                "Selecione um arquivo de vídeo.";

        } elseif (
            $_FILES["arquivo_video"]["error"]
                !== UPLOAD_ERR_OK
        ) {

            $mensagem =
                "Ocorreu um erro durante o upload do vídeo.";

        } else {

            $arquivo =
                $_FILES["arquivo_video"];


            /* Limite interno: 200 MB */

            $tamanhoMaximo =
                200 * 1024 * 1024;


            if (
                $arquivo["size"] >
                $tamanhoMaximo
            ) {

                $mensagem =
                    "O vídeo deve possuir no máximo 200 MB.";

            } else {


                /* =========================
                   VALIDAÇÃO MIME
                ========================== */

                $finfo =
                    new finfo(
                        FILEINFO_MIME_TYPE
                    );

                $mime =
                    $finfo->file(
                        $arquivo["tmp_name"]
                    );


                $tiposPermitidos = [

                    "video/mp4" =>
                        "mp4",

                    "video/webm" =>
                        "webm",

                    "video/ogg" =>
                        "ogg"

                ];


                if (
                    !isset(
                        $tiposPermitidos[$mime]
                    )
                ) {

                    $mensagem =
                        "Formato de vídeo não permitido. Use MP4, WebM ou OGG.";

                } else {


                    /* =========================
                       NOME SEGURO
                    ========================== */

                    $extensao =
                        $tiposPermitidos[$mime];


                    $nomeArquivo =
                        bin2hex(
                            random_bytes(16)
                        ) .
                        "." .
                        $extensao;


                    /* =========================
                       DIRETÓRIO
                    ========================== */

                    $pastaUpload =
                        __DIR__ .
                        "/../../uploads/videos/";


                    if (
                        !is_dir(
                            $pastaUpload
                        )
                    ) {

                        mkdir(
                            $pastaUpload,
                            0755,
                            true
                        );
                    }


                    $destino =
                        $pastaUpload .
                        $nomeArquivo;


                    /* =========================
                       MOVE O ARQUIVO
                    ========================== */

                    if (
                        move_uploaded_file(
                            $arquivo["tmp_name"],
                            $destino
                        )
                    ) {

                        $arquivoMovido =
                            true;

                        $caminhoFisicoArquivo =
                            $destino;


                        $caminho_arquivo =
                            "/nexusmedia/uploads/videos/" .
                            $nomeArquivo;


                        /* =====================
                           GETID3
                        ====================== */

                        $getID3 =
                            new getID3();


                        $informacoesVideo =
                            $getID3->analyze(
                                $destino
                            );


                        if (
                            !empty(
                                $informacoesVideo[
                                    "error"
                                ]
                            )
                        ) {

                            if (
                                is_file(
                                    $destino
                                )
                            ) {

                                unlink(
                                    $destino
                                );
                            }


                            $arquivoMovido =
                                false;

                            $caminho_arquivo =
                                "";


                            $mensagem =
                                "Não foi possível analisar o arquivo de vídeo.";

                        } elseif (
                            isset(
                                $informacoesVideo[
                                    "playtime_seconds"
                                ]
                            ) &&
                            $informacoesVideo[
                                "playtime_seconds"
                            ] > 0
                        ) {


                            /*
                             * A duração é salva
                             * em segundos no banco.
                             */

                            $duracao =
                                (int) round(
                                    $informacoesVideo[
                                        "playtime_seconds"
                                    ]
                                );


                        } else {


                            if (
                                is_file(
                                    $destino
                                )
                            ) {

                                unlink(
                                    $destino
                                );
                            }


                            $arquivoMovido =
                                false;

                            $caminho_arquivo =
                                "";


                            $mensagem =
                                "Não foi possível identificar a duração do vídeo.";
                        }


                    } else {

                        $mensagem =
                            "Não foi possível salvar o arquivo enviado.";
                    }
                }
            }
        }
    }


    /* ====================================
       VALIDAÇÃO FINAL
    ==================================== */

    if (
        empty($mensagem) &&
        !empty($id_categoria) &&
        !empty($id_tipo_conteudo) &&
        !empty($titulo) &&
        (
            !empty($url_video) ||
            !empty($caminho_arquivo)
        )
    ) {


        $resultado =
            $controller->cadastrar(

                $id_categoria,
                $id_tipo_conteudo,
                $id_usuario,

                $titulo,
                $descricao,

                $caminho_arquivo,
                $url_video,

                $duracao
            );


        if ($resultado) {

            header(
                "Location: listar.php"
            );

            exit;

        } else {


            /*
             * Caso o arquivo tenha sido salvo
             * mas o INSERT no banco falhe,
             * removemos o arquivo órfão.
             */

            if (
                $arquivoMovido &&
                is_file(
                    $caminhoFisicoArquivo
                )
            ) {

                unlink(
                    $caminhoFisicoArquivo
                );
            }


            $mensagem =
                "Erro ao cadastrar o vídeo.";
        }


    } elseif (
        empty($mensagem)
    ) {

        $mensagem =
            "Preencha os campos obrigatórios.";
    }
}


/* ========================================
   TEMPLATE
======================================== */

require_once "../template/header.php";

?>


<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            ▶
        </span>

        <h1>
            Cadastrar vídeo
        </h1>

        <p>
            Adicione um novo conteúdo ao NexusMedia
            e defina como o vídeo será organizado.
        </p>

    </div>

</section>


<div
    class="form-pagina-container video-form-container"
>

    <div class="form-pagina-card">


        <!-- MENSAGEM -->

        <?php if (!empty($mensagem)): ?>

            <div class="mensagem-erro">

                <?php
                echo htmlspecialchars(
                    $mensagem
                );
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
            class="form-padrao"
        >


            <!-- =================================
                 INFORMAÇÕES PRINCIPAIS
            ================================== -->

            <div class="video-form-secao">

                <div class="video-form-secao-cabecalho">

                    <h2>
                        Informações do conteúdo
                    </h2>

                    <p>
                        Informe os dados principais do vídeo.
                    </p>

                </div>


                <div class="form-grupo">

                    <label for="titulo">
                        Título
                    </label>

                    <input
                        type="text"
                        id="titulo"
                        name="titulo"
                        maxlength="255"
                        placeholder="Digite o título do vídeo"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["titulo"] ?? ""
                        );
                        ?>"
                        required
                    >

                </div>


                <div class="form-grupo">

                    <label for="descricao">
                        Descrição
                    </label>

                    <textarea
                        id="descricao"
                        name="descricao"
                        rows="5"
                        placeholder="Descreva brevemente o conteúdo do vídeo"
                    ><?php
                    echo htmlspecialchars(
                        $_POST["descricao"] ?? ""
                    );
                    ?></textarea>

                </div>

            </div>


            <!-- =================================
                 ORGANIZAÇÃO
            ================================== -->

            <div class="video-form-secao">

                <div class="video-form-secao-cabecalho">

                    <h2>
                        Organização
                    </h2>

                    <p>
                        Escolha a categoria e o tipo
                        de conteúdo.
                    </p>

                </div>


                <div class="video-form-grid">


                    <!-- CATEGORIA -->

                    <div class="form-grupo">

                        <label for="id_categoria">
                            Categoria
                        </label>

                        <select
                            id="id_categoria"
                            name="id_categoria"
                            required
                        >

                            <option value="">
                                Selecione uma categoria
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
                                        isset(
                                            $_POST[
                                                "id_categoria"
                                            ]
                                        ) &&
                                        (int)
                                        $_POST[
                                            "id_categoria"
                                        ]
                                        ===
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


                    <!-- TIPO -->

                    <div class="form-grupo">

                        <label for="id_tipo_conteudo">
                            Tipo de conteúdo
                        </label>

                        <select
                            id="id_tipo_conteudo"
                            name="id_tipo_conteudo"
                            required
                        >

                            <option value="">
                                Selecione o tipo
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
                                        isset(
                                            $_POST[
                                                "id_tipo_conteudo"
                                            ]
                                        ) &&
                                        (int)
                                        $_POST[
                                            "id_tipo_conteudo"
                                        ]
                                        ===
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

                </div>

            </div>


            <!-- =================================
                 ORIGEM DO VÍDEO
            ================================== -->

            <div class="video-form-secao">


                <div class="video-form-secao-cabecalho">

                    <h2>
                        Origem do vídeo
                    </h2>

                    <p>
                        Escolha de onde o conteúdo será carregado.
                    </p>

                </div>


                <?php

                $origemSelecionada =
                    $_POST["origem_video"]
                    ?? "internet";

                ?>


                <div class="video-origem-opcoes">


                    <!-- INTERNET -->

                    <label class="video-origem-opcao">

                        <input
                            type="radio"
                            name="origem_video"
                            value="internet"
                            class="origem-video-radio"

                            <?php
                            if (
                                $origemSelecionada
                                === "internet"
                            ) {

                                echo "checked";
                            }
                            ?>
                        >

                        <span>

                            <strong>
                                Vídeo da internet
                            </strong>

                            <small>
                                YouTube ou outra URL suportada
                            </small>

                        </span>

                    </label>


                    <!-- LOCAL -->

                    <label class="video-origem-opcao">

                        <input
                            type="radio"
                            name="origem_video"
                            value="local"
                            class="origem-video-radio"

                            <?php
                            if (
                                $origemSelecionada
                                === "local"
                            ) {

                                echo "checked";
                            }
                            ?>
                        >

                        <span>

                            <strong>
                                Vídeo local
                            </strong>

                            <small>
                                Arquivo enviado do computador
                            </small>

                        </span>

                    </label>

                </div>


                <!-- =============================
                     URL
                ============================== -->

                <div
                    class="video-origem-campo"
                    id="origem-internet"
                >

                    <div class="form-grupo">

                        <label for="url_video">
                            URL do vídeo
                        </label>

                        <input
                            type="url"
                            id="url_video"
                            name="url_video"
                            maxlength="500"
                            placeholder="https://www.youtube.com/watch?v=..."
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["url_video"]
                                ?? ""
                            );
                            ?>"
                        >

                        <small>
                            Cole a URL do vídeo disponível
                            na internet.
                        </small>

                    </div>

                </div>


                <!-- =============================
                     ARQUIVO LOCAL
                ============================== -->

                <div
                    class="video-origem-campo"
                    id="origem-local"
                >

                    <div class="form-grupo">

                        <label for="arquivo_video">
                            Selecionar vídeo
                        </label>

                        <input
                            type="file"
                            id="arquivo_video"
                            name="arquivo_video"
                            accept="video/mp4,video/webm,video/ogg"
                        >

                        <small>
                            Formatos permitidos:
                            MP4, WebM ou OGG.
                            Tamanho máximo: 200 MB.
                        </small>

                    </div>


                    <div class="video-duracao-info">

                        <strong>
                            Duração automática
                        </strong>

                        <p>
                            O NexusMedia identificará
                            automaticamente a duração
                            do arquivo enviado.
                        </p>

                    </div>

                </div>


                <!-- =============================
                     DURAÇÃO DE URL
                ============================== -->

                <div
                    class="video-duracao-info"
                    id="duracao-internet-info"
                >

                    <strong>
                        Duração do vídeo externo
                    </strong>

                    <p>
                        A duração automática para vídeos
                        externos ficará indisponível enquanto
                        a integração com a API do provedor
                        não estiver configurada.
                    </p>

                </div>

            </div>


            <!-- =================================
                 AÇÕES
            ================================== -->

            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-principal-form"
                >
                    Cadastrar vídeo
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
$tituloPagina = "Cadastrar Vídeo";
$cssPagina = "videos.css";

require_once "../template/header.php";
?>