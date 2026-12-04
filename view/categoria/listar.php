<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/CategoriaController.php";

$categoriaController = new CategoriaController();

$categorias = $categoriaController->listar();

require_once "../template/header.php";

?>

<section class="categorias-cabecalho">

    <div>

        <span class="categorias-icone">
            ▦
        </span>

        <h1>Categorias</h1>

        <p>
            Organize os vídeos do NexusMedia
            em grupos de conteúdo.
        </p>

    </div>

    <a
        href="cadastrar.php"
        class="botao-principal"
    >
        + Nova categoria
    </a>

</section>


<?php if (empty($categorias)): ?>

    <div class="estado-vazio categoria-vazio">

        <span class="categoria-vazio-icone">
            ▦
        </span>

        <h2>
            Nenhuma categoria cadastrada
        </h2>

        <p>
            Crie uma categoria para começar
            a organizar os vídeos da plataforma.
        </p>

        <a
            href="cadastrar.php"
            class="botao-principal"
        >
            Cadastrar categoria
        </a>

    </div>


<?php else: ?>

    <div class="categorias-resultado">

        <p>
            <?php echo count($categorias); ?>
            categoria(s) cadastrada(s)
        </p>

    </div>


    <div class="grade-categorias">

        <?php foreach ($categorias as $categoria): ?>

            <article class="categoria-card">

                <div class="categoria-card-topo">

                    <div class="categoria-card-icone">
                        ▦
                    </div>

                    <span class="categoria-card-id">

                        ID
                        <?php
                        echo (int) $categoria["id_categoria"];
                        ?>

                    </span>

                </div>


                <h2>
                    <?php
                    echo htmlspecialchars(
                        $categoria["nome"]
                    );
                    ?>
                </h2>


                <?php if (!empty($categoria["descricao"])): ?>

                    <p class="categoria-card-descricao">

                        <?php
                        echo htmlspecialchars(
                            $categoria["descricao"]
                        );
                        ?>

                    </p>

                <?php else: ?>

                    <p class="categoria-card-descricao categoria-sem-descricao">
                        Sem descrição.
                    </p>

                <?php endif; ?>


                <small class="categoria-data">

                    Criada em:

                    <?php
                    echo htmlspecialchars(
                        $categoria["data_criacao"]
                    );
                    ?>

                </small>


                <div class="categoria-acoes">


                    <!-- EDITAR -->

                    <form
                        action="editar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $categoria["id_categoria"];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-secundario"
                        >
                            Editar
                        </button>

                    </form>


                    <!-- EXCLUIR -->

                    <form
                        action="excluir.php"
                        method="GET"
                        data-confirmar="Tem certeza que deseja excluir esta categoria?"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $categoria["id_categoria"];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-excluir-categoria"
                        >
                            Excluir
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<p class="categorias-voltar">

    <a href="../../index.php">
        ← Voltar ao início
    </a>

</p>


<?php $tituloPagina = "Categorias";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>