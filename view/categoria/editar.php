<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/CategoriaController.php";

$categoriaController = new CategoriaController();

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id_categoria = (int) $_GET["id"];

$categoria = $categoriaController->buscarPorId(
    $id_categoria
);

if (!$categoria) {
    header("Location: listar.php");
    exit;
}

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if (!empty($nome)) {

        if (
            $categoriaController->atualizar(
                $id_categoria,
                $nome,
                $descricao
            )
        ) {

            $mensagem = "Categoria atualizada com sucesso!";
            $sucesso = true;

            $categoria = $categoriaController->buscarPorId(
                $id_categoria
            );

        } else {

            $mensagem = "Erro ao atualizar categoria.";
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

        <h1>Editar categoria</h1>

        <p>
            Atualize as informações da categoria selecionada.
        </p>

    </div>

</section>


<div class="form-pagina-container">

    <div class="form-pagina-card">


        <div class="edicao-identificador">

            <span>
                Categoria
            </span>

            <strong>
                #<?php echo $id_categoria; ?>
            </strong>

        </div>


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


            <div class="form-grupo">

                <label for="nome">
                    Nome da categoria
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?php
                    echo htmlspecialchars(
                        $categoria["nome"]
                    );
                    ?>"
                    required
                >

                <small>
                    Utilize um nome claro para identificar
                    os conteúdos desta categoria.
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
                    $categoria["descricao"] ?? ""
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
        ← Voltar para Categorias
    </a>

</p>


<?php $tituloPagina = "Editar Categoria";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>