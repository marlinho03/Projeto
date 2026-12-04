<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/PlaylistController.php";

$playlistController =
    new PlaylistController();

$id_usuario =
    (int) $_SESSION["usuario_id"];

$mensagem = "";


/* ========================================
   CADASTRO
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
            $playlistController->cadastrar(
                $id_usuario,
                $nome,
                $descricao
            );


        if ($resultado) {

            header(
                "Location: listar.php"
            );

            exit;

        } else {

            $mensagem =
                "Não foi possível cadastrar a playlist.";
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
            Nova playlist
        </h1>

        <p>
            Crie uma coleção personalizada
            para organizar seus vídeos.
        </p>

    </div>

</section>


<!-- =====================================
     FORMULÁRIO
====================================== -->

<div class="form-pagina-container">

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
                    placeholder="Ex.: Estudos PHP"
                    value="<?php
                    echo htmlspecialchars(
                        $_POST["nome"] ?? ""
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
                    placeholder="Ex.: Vídeos para revisar antes da avaliação"
                ><?php
                echo htmlspecialchars(
                    $_POST["descricao"] ?? ""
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
                    Criar playlist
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


<!-- =====================================
     VOLTAR
====================================== -->

<p class="form-pagina-voltar">

    <a href="listar.php">
        ← Voltar para Minhas Playlists
    </a>

</p>


<?php

require_once "../template/footer.php";

?>