<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/VideoController.php";
require_once __DIR__ . "/../../helper/VideoHelper.php";
require_once __DIR__ . "/../../lib/getid3/getid3/getid3.php";

$controller = new VideoController();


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
   BUSCA DO VÍDEO
======================================== */

$video =
    $controller->buscarPorId(
        $id_video
    );

if (!$video) {

    header("Location: listar.php");
    exit;
}


/* ========================================
   PERMISSÕES
======================================== */

$id_usuario_logado =
    (int) $_SESSION["usuario_id"];

$ehAdministrador =
    isset($_SESSION["usuario_tipo"]) &&
    $_SESSION["usuario_tipo"]
        === "administrador";

$ehProprietario =
    (int) $video["id_usuario"]
        === $id_usuario_logado;

if (
    !$ehAdministrador &&
    !$ehProprietario
) {

    header("Location: listar.php");
    exit;
}


/* ========================================
   DADOS AUXILIARES
======================================== */

$categorias =
    $controller->listarCategorias();

$tiposConteudo =
    $controller->listarTiposConteudo();

$mensagem = "";


/* ========================================
   ATUALIZAÇÃO
======================================== */

if (
    $_SERVER["REQUEST_METHOD"]
        === "POST"
) {

    $id_categoria =
        $_POST["id_categoria"] ?? "";

    $id_tipo_conteudo =
        $_POST["id_tipo_conteudo"] ?? "";

    /*
     * Preserva o proprietário original.
     */
    $id_usuario =
        (int) $video["id_usuario"];

    $titulo =
        trim($_POST["titulo"] ?? "");

    $descricao =
        trim($_POST["descricao"] ?? "");

    $origem_video =
        $_POST["origem_video"]
        ?? "internet";


    /* ====================================
       ESTADO ATUAL
    ==================================== */

    $caminhoAntigo =
        $video["caminho_arquivo"]
        ?? "";

    $urlAntiga =
        $video["url_video"]
        ?? "";

    $duracaoAntiga =
        (int) (
            $video["duracao"]
            ?? 0
        );


    /*
     * Inicialmente preservaremos
     * a duração já existente.
     */
    $duracao =
        $duracaoAntiga;

    $caminho_arquivo = "";
    $url_video = "";

    $arquivoNovoMovido =
        false;

    $caminhoFisicoNovo =
        "";


    /* ====================================
       VÍDEO DA INTERNET
    ==================================== */

    if (
        $origem_video === "internet"
    ) {

        $url_video =
            trim(
                $_POST["url_video"]
                ?? ""
            );

        $caminho_arquivo =
            "";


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
         * Ainda não conseguimos consultar
         * automaticamente a duração do YouTube
         * nesta rede.
         *
         * Se a URL continuar exatamente igual,
         * preservamos a duração existente.
         *
         * Se a URL for alterada, zeramos
         * a duração para não guardar
         * a duração de outro vídeo.
         */

        if (
            !empty($mensagem)
        ) {

            // Não fazemos nada.

        } elseif (
            !empty($urlAntiga) &&
            $urlAntiga === $url_video
        ) {

            $duracao =
                $duracaoAntiga;

        } else {

            $duracao = 0;
        }
    }


    /* ====================================
       VÍDEO LOCAL
    ==================================== */

    if (
        $origem_video === "local" &&
        empty($mensagem)
    ) {

        /*
         * Sem upload novo:
         * mantém arquivo e duração existentes.
         */

        $caminho_arquivo =
            $caminhoAntigo;

        $url_video = "";

        $duracao =
            $duracaoAntiga;


        $temArquivoNovo =
            isset(
                $_FILES["arquivo_video"]
            ) &&
            $_FILES["arquivo_video"]["error"]
                !== UPLOAD_ERR_NO_FILE;


        /*
         * Não existe arquivo antigo
         * e também não foi enviado
         * um arquivo novo.
         */

        if (
            !$temArquivoNovo &&
            empty($caminhoAntigo)
        ) {

            $mensagem =
                "Selecione um arquivo de vídeo.";

        } elseif ($temArquivoNovo) {

            $arquivo =
                $_FILES["arquivo_video"];


            /* ================================
               ERRO DE UPLOAD
            ================================= */

            if (
                $arquivo["error"]
                    !== UPLOAD_ERR_OK
            ) {

                $mensagem =
                    "Ocorreu um erro durante o upload do vídeo.";

            } else {


                /* ============================
                   LIMITE DE 200 MB
                ============================= */

                $tamanhoMaximo =
                    200 * 1024 * 1024;


                if (
                    $arquivo["size"]
                        > $tamanhoMaximo
                ) {

                    $mensagem =
                        "O vídeo deve possuir no máximo 200 MB.";

                } else {


                    /* ========================
                       VALIDAÇÃO MIME
                    ========================= */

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
                            $tiposPermitidos[
                                $mime
                            ]
                        )
                    ) {

                        $mensagem =
                            "Formato de vídeo não permitido. Use MP4, WebM ou OGG.";

                    } else {


                        /* ====================
                           NOME ÚNICO
                        ===================== */

                        $extensao =
                            $tiposPermitidos[
                                $mime
                            ];

                        $nomeArquivo =
                            bin2hex(
                                random_bytes(16)
                            )
                            . "."
                            . $extensao;


                        /* ====================
                           PASTA DE UPLOAD
                        ===================== */

                        $pastaUpload =
                            __DIR__
                            . "/../../uploads/videos/";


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
                            $pastaUpload
                            . $nomeArquivo;


                        /* ====================
                           MOVE O ARQUIVO
                        ===================== */

                        if (
                            move_uploaded_file(
                                $arquivo[
                                    "tmp_name"
                                ],
                                $destino
                            )
                        ) {

                            $arquivoNovoMovido =
                                true;

                            $caminhoFisicoNovo =
                                $destino;

                            $caminho_arquivo =
                                "/nexusmedia/uploads/videos/"
                                . $nomeArquivo;


                            /* =================
                               GETID3
                            ================== */

                            $getID3 =
                                new getID3();


                            $informacoesVideo =
                                $getID3->analyze(
                                    $destino
                                );


                            /*
                             * Caso getID3 encontre
                             * algum erro crítico.
                             */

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


                                $arquivoNovoMovido =
                                    false;

                                $caminhoFisicoNovo =
                                    "";

                                $caminho_arquivo =
                                    $caminhoAntigo;

                                $duracao =
                                    $duracaoAntiga;


                                $mensagem =
                                    "Não foi possível analisar o novo arquivo de vídeo.";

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
                                 * NOVA DURAÇÃO
                                 * calculada automaticamente.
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


                                $arquivoNovoMovido =
                                    false;

                                $caminhoFisicoNovo =
                                    "";

                                $caminho_arquivo =
                                    $caminhoAntigo;

                                $duracao =
                                    $duracaoAntiga;


                                $mensagem =
                                    "Não foi possível identificar a duração do novo vídeo.";
                            }


                        } else {

                            $mensagem =
                                "Não foi possível salvar o novo vídeo.";
                        }
                    }
                }
            }
        }
    }


    /* ====================================
       UPDATE NO BANCO
    ==================================== */

    if (
        empty($mensagem) &&
        !empty($id_categoria) &&
        !empty($id_tipo_conteudo) &&
        !empty($titulo) &&
        (
            !empty($caminho_arquivo) ||
            !empty($url_video)
        )
    ) {

        $resultado =
            $controller->atualizar(

                $id_video,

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


            /* ============================
               REMOVE ARQUIVO ANTIGO
            ============================= */

            /*
             * Só removemos depois que
             * o UPDATE do banco funcionou.
             */

            if (
                !empty($caminhoAntigo) &&
                $caminhoAntigo
                    !== $caminho_arquivo &&
                strpos(
                    $caminhoAntigo,
                    "/nexusmedia/uploads/videos/"
                ) === 0
            ) {

                $nomeArquivoAntigo =
                    basename(
                        $caminhoAntigo
                    );


                $arquivoFisicoAntigo =
                    __DIR__
                    . "/../../uploads/videos/"
                    . $nomeArquivoAntigo;


                if (
                    is_file(
                        $arquivoFisicoAntigo
                    )
                ) {

                    unlink(
                        $arquivoFisicoAntigo
                    );
                }
            }


            header(
                "Location: listar.php"
            );

            exit;


        } else {


            /* ============================
               UPDATE FALHOU
            ============================= */

            /*
             * Remove apenas o novo upload.
             * O arquivo antigo permanece.
             */

            if (
                $arquivoNovoMovido &&
                !empty(
                    $caminhoFisicoNovo
                ) &&
                is_file(
                    $caminhoFisicoNovo
                )
            ) {

                unlink(
                    $caminhoFisicoNovo
                );
            }


            $mensagem =
                "Erro ao atualizar o vídeo.";
        }


    } elseif (
        empty($mensagem)
    ) {

        $mensagem =
            "Preencha os campos obrigatórios e informe uma origem válida para o vídeo.";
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
            Editar vídeo
        </h1>

        <p>
            Atualize as informações e a origem
            do vídeo selecionado.
        </p>

    </div>

</section>


<div
    class="form-pagina-container video-form-container"
>

    <div class="form-pagina-card">


        <!-- IDENTIFICAÇÃO -->

        <div class="edicao-identificador">

            <span>
                Vídeo
            </span>

            <strong>
                #<?php echo $id_video; ?>
            </strong>

        </div>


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


            <!-- =============================
                 INFORMAÇÕES PRINCIPAIS
            ============================== -->

            <div class="video-form-secao">

                <div class="video-form-secao-cabecalho">

                    <h2>
                        Informações do conteúdo
                    </h2>

                    <p>
                        Atualize o título e a descrição
                        apresentados na plataforma.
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
                        value="<?php
                        echo htmlspecialchars(
                            $video["titulo"]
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
                        $video["descricao"]
                        ?? ""
                    );
                    ?></textarea>

                </div>

            </div>


            <!-- =============================
                 ORGANIZAÇÃO
            ============================== -->

            <div class="video-form-secao">

                <div class="video-form-secao-cabecalho">

                    <h2>
                        Organização
                    </h2>

                    <p>
                        Defina a categoria
                        e o tipo de conteúdo.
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
                                        (int)
                                        $categoria[
                                            "id_categoria"
                                        ]
                                        ===
                                        (int)
                                        $video[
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
                                        (int)
                                        $tipo[
                                            "id_tipo_conteudo"
                                        ]
                                        ===
                                        (int)
                                        $video[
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


            <!-- =============================
                 ORIGEM DO VÍDEO
            ============================== -->

            <div class="video-form-secao">

                <div class="video-form-secao-cabecalho">

                    <h2>
                        Origem do vídeo
                    </h2>

                    <p>
                        Escolha de onde
                        o conteúdo será carregado.
                    </p>

                </div>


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
                                !empty(
                                    $video["url_video"]
                                )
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
                                empty(
                                    $video["url_video"]
                                ) &&
                                !empty(
                                    $video[
                                        "caminho_arquivo"
                                    ]
                                )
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


                <!-- =========================
                     INTERNET
                ========================== -->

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
                                $video[
                                    "url_video"
                                ]
                                ?? ""
                            );
                            ?>"
                        >

                        <small>
                            Cole a URL do vídeo disponível
                            na internet.
                        </small>

                    </div>


                    <div class="video-duracao-info">

                        <strong>
                            Duração automática
                        </strong>

                        <p>
                            A duração automática para vídeos
                            externos ainda não está disponível
                            neste ambiente.
                        </p>

                    </div>

                </div>


                <!-- =========================
                     LOCAL
                ========================== -->

                <div
                    class="video-origem-campo"
                    id="origem-local"
                >

                    <div class="form-grupo">


                        <?php if (
                            !empty(
                                $video[
                                    "caminho_arquivo"
                                ]
                            )
                        ): ?>

                            <div class="video-arquivo-atual">

                                <span>
                                    Arquivo atual
                                </span>

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        basename(
                                            $video[
                                                "caminho_arquivo"
                                            ]
                                        )
                                    );
                                    ?>

                                </strong>

                            </div>

                        <?php endif; ?>


                        <label for="arquivo_video">
                            Substituir vídeo local
                        </label>

                        <input
                            type="file"
                            id="arquivo_video"
                            name="arquivo_video"
                            accept="video/mp4,video/webm,video/ogg"
                        >


                        <?php if (
                            !empty(
                                $video[
                                    "caminho_arquivo"
                                ]
                            )
                        ): ?>

                            <small>
                                Deixe sem selecionar
                                um novo arquivo para manter
                                o vídeo atual.
                            </small>

                        <?php else: ?>

                            <small>
                                Selecione um arquivo
                                MP4, WebM ou OGG.
                            </small>

                        <?php endif; ?>


                        <div class="video-duracao-info">

                            <strong>
                                Duração automática
                            </strong>

                            <p>

                                Duração atual:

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

                            </p>

                            <p>
                                Se o arquivo for substituído,
                                o getID3 recalculará
                                automaticamente a duração.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =============================
                 AÇÕES
            ============================== -->

            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-principal-form"
                >
                    Salvar alterações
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
$tituloPagina = "Editar Vídeo";
$cssPagina = "videos.css";

require_once "../template/header.php";
?>