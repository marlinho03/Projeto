<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/CategoriaController.php";

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $categoriaController = new CategoriaController();

    $nome = trim($_POST["nome"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if (!empty($nome)) {

        if (
            $categoriaController->cadastrar(
                $nome,
                $descricao
            )
        ) {

            $mensagem = "Categoria cadastrada com sucesso!";
            $sucesso = true;

        } else {

            $mensagem = "Erro ao cadastrar categoria.";
        }

    } else {

        $mensagem = "Informe o nome da categoria.";
    }
}

require_once "../template/header.php";

?>

<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            ▦
        </span>

        <h1>Nova categoria</h1>

        <p>
            Crie uma categoria para organizar
            os vídeos disponíveis no NexusMedia.
        </p>

    </div>

</section>


<div class="form-pagina-container">

    <div class="form-pagina-card">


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


        <form method="POST" class="form-padrao">


            <div class="form-grupo">

                <label for="nome">
                    Nome da categoria
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Ex.: Cinema e TV"
                    value="<?php
                    echo htmlspecialchars(
                        $_POST["nome"] ?? ""
                    );
                    ?>"
                    required
                >

                <small>
                    Escolha um nome claro para identificar
                    o grupo de conteúdos.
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
                    placeholder="Descreva brevemente os conteúdos desta categoria"
                ><?php
                echo htmlspecialchars(
                    $_POST["descricao"] ?? ""
                );
                ?></textarea>

                <small>
                    A descrição é opcional.
                </small>

            </div>


            <div class="form-acoes">

                <button
                    type="submit"
                    class="botao-principal-form"
                >
                    Cadastrar categoria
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
        ← Voltar para Categorias
    </a>

</p>


<?php $tituloPagina = "Nova Categoria";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>