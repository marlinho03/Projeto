<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/TipoConteudoController.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if (!empty($nome) && !empty($descricao)) {

        $controller = new TipoConteudoController();

        $resultado = $controller->cadastrar(
            $nome,
            $descricao
        );

        if ($resultado) {

            header("Location: listar.php");
            exit;

        } else {

            $mensagem = "Erro ao cadastrar o tipo de conteúdo.";
        }

    } else {

        $mensagem = "Preencha todos os campos.";
    }
}

require_once "../template/header.php";

?>


<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            ◈
        </span>

        <h1>Novo tipo de conteúdo</h1>

        <p>
            Crie um tipo para classificar o formato
            dos vídeos disponíveis no NexusMedia.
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


        <form
            method="POST"
            class="form-padrao"
        >


            <div class="form-grupo">

                <label for="nome">
                    Nome do tipo de conteúdo
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Ex.: Tutorial"
                    value="<?php
                    echo htmlspecialchars(
                        $_POST["nome"] ?? ""
                    );
                    ?>"
                    required
                >

                <small>
                    Informe o formato principal do conteúdo,
                    como Filme, Série, Tutorial ou Documentário.
                </small>

            </div>


            <div class="form-grupo">

                <label for="descricao">
                    Descrição
                </label>

                <textarea
                    id="descricao"
                    name="descricao"
                    rows="5"
                    placeholder="Descreva brevemente este tipo de conteúdo"
                    required
                ><?php
                echo htmlspecialchars(
                    $_POST["descricao"] ?? ""
                );
                ?></textarea>

                <small>
                    Explique de forma simples qual conteúdo
                    pertence a este tipo.
                </small>

            </div>


            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-principal-form"
                >
                    Cadastrar tipo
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
        ← Voltar para Tipos de Conteúdo
    </a>

</p>


<?php $tituloPagina = "Novo Tipo de Conteúdo";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>