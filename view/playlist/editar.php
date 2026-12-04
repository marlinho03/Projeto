<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";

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
   BUSCAR PLAYLIST
======================================== */

$playlist =
    $playlistController
        ->buscarPorIdEUsuario(
            $id_playlist,
            $id_usuario
        );


/*
 * A playlist precisa existir
 * e pertencer ao usuário logado.
 */
if (!$playlist) {

    header("Location: listar.php");
    exit;
}


$mensagem = "";
$sucesso = false;


/* ========================================
   ATUALIZAR
======================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome =
        trim(
            $_POST["nome"] ?? ""
        );

    $descricao =
        trim(
            $_POST["descricao"] ?? ""
        );


    if (empty($nome)) {

        $mensagem =
            "Informe o nome da playlist.";

    } elseif (strlen($nome) > 150) {

        $mensagem =
            "O nome da playlist deve possuir no máximo 150 caracteres.";

    } elseif (strlen($descricao) > 255) {

        $mensagem =
            "A descrição deve possuir no máximo 255 caracteres.";

    } else {

        $resultado =
            $playlistController->atualizar(
                $id_playlist,
                $id_usuario,
                $nome,
                $descricao
            );


        if ($resultado) {

            /*
             * Busca novamente para atualizar
             * os dados mostrados na tela.
             */
            $playlist =
                $playlistController
                    ->buscarPorIdEUsuario(
                        $id_playlist,
                        $id_usuario
                    );

            $mensagem =
                "Playlist atualizada com sucesso!";

            $sucesso = true;

        } else {

            $mensagem =
                "Não foi possível atualizar a playlist.";
        }
    }
}


require_once "../template/header.php";

?>


<!-- =====================================
     CABEÇALHO
====================================== -->

<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            ▤
        </span>

        <h1>
            Editar playlist
        </h1>

        <p>
            Atualize o nome e a descrição
            desta coleção.
        </p>

    </div>

</section>


<!-- =====================================
     FORMULÁRIO
====================================== -->

<div class="form-pagina-container">

    <div class="form-pagina-card">


        <!-- IDENTIFICAÇÃO -->

        <div class="edicao-identificador">

            <span>
                Playlist
            </span>

            <strong>
                #<?php
                echo $id_playlist;
                ?>
            </strong>

        </div>


        <!-- MENSAGEM -->

        <?php if (!empty($mensagem)): ?>

            <div
                class="<?php
                echo $sucesso
                    ? "mensagem-sucesso"
                    : "mensagem-erro";
                ?>"
            >

                <?php
                echo htmlspecialchars(
                    $mensagem
                );
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            class="form-padrao"
        >


            <!-- NOME -->

            <div class="form-grupo">

                <label for="nome">
                    Nome da playlist
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    maxlength="150"
                    value="<?php
                    echo htmlspecialchars(
                        $playlist["nome"]
                    );
                    ?>"
                    required
                >

                <small>
                    Escolha um nome que facilite
                    identificar a coleção.
                </small>

            </div>


            <!-- DESCRIÇÃO -->

            <div class="form-grupo">

                <label for="descricao">
                    Descrição
                </label>

                <textarea
                    id="descricao"
                    name="descricao"
                    rows="5"
                    maxlength="255"
                    placeholder="Descreva brevemente esta playlist"
                ><?php
                echo htmlspecialchars(
                    $playlist["descricao"]
                    ?? ""
                );
                ?></textarea>

                <small>
                    A descrição é opcional.
                    Máximo de 255 caracteres.
                </small>

            </div>


            <!-- AÇÕES -->

            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-principal-form"
                >
                    Salvar alterações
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


<!-- =====================================
     VOLTAR
====================================== -->

<p class="form-pagina-voltar">

    <a
        href="visualizar.php?id=<?php
        echo $id_playlist;
        ?>"
    >
        ← Voltar para a playlist
    </a>

</p>


<?php

$tituloPagina = "Editar Playlist";
$cssPagina = "playlists.css";

require_once "../template/header.php";

?>