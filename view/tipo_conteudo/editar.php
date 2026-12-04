<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/TipoConteudoController.php";

$controller = new TipoConteudoController();

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET["id"];

$tipoConteudo = $controller->buscarPorId($id);

if (!$tipoConteudo) {
    header("Location: listar.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if (!empty($nome) && !empty($descricao)) {

        $resultado = $controller->atualizar(
            $id,
            $nome,
            $descricao
        );

        if ($resultado) {

            header("Location: listar.php");
            exit;

        } else {

            $mensagem = "Erro ao atualizar o tipo de conteúdo.";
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

        <h1>Editar tipo de conteúdo</h1>

        <p>
            Atualize as informações do tipo
            de conteúdo selecionado.
        </p>

    </div>

</section>


<div class="form-pagina-container">

    <div class="form-pagina-card">


        <div class="edicao-identificador">

            <span>
                Tipo de conteúdo
            </span>

            <strong>
                #<?php echo $id; ?>
            </strong>

        </div>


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
                    value="<?php
                    echo htmlspecialchars(
                        $tipoConteudo["nome"]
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
                    required
                ><?php
                echo htmlspecialchars(
                    $tipoConteudo["descricao"]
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
        ← Voltar para Tipos de Conteúdo
    </a>

</p>


<?php $tituloPagina = "Editar Tipo de Conteúdo";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>