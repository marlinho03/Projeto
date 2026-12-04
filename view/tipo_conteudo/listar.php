<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/TipoConteudoController.php";

$tipoConteudoController = new TipoConteudoController();

$tipos = $tipoConteudoController->listar();

require_once "../template/header.php";

?>

<section class="tipos-cabecalho">

    <div>

        <span class="tipos-icone">
            ◈
        </span>

        <h1>Tipos de Conteúdo</h1>

        <p>
            Classifique os vídeos de acordo com
            o formato do conteúdo publicado.
        </p>

    </div>

    <a
        href="cadastrar.php"
        class="botao-principal"
    >
        + Novo tipo de conteúdo
    </a>

</section>


<?php if (empty($tipos)): ?>

    <div class="estado-vazio tipo-vazio">

        <span class="tipo-vazio-icone">
            ◈
        </span>

        <h2>
            Nenhum tipo de conteúdo cadastrado
        </h2>

        <p>
            Cadastre tipos de conteúdo para classificar
            melhor os vídeos do NexusMedia.
        </p>

        <a
            href="cadastrar.php"
            class="botao-principal"
        >
            Cadastrar tipo
        </a>

    </div>


<?php else: ?>

    <div class="tipos-resultado">

        <p>
            <?php echo count($tipos); ?>
            tipo(s) de conteúdo cadastrado(s)
        </p>

    </div>


    <div class="grade-tipos">

        <?php foreach ($tipos as $tipo): ?>

            <article class="tipo-card">

                <div class="tipo-card-topo">

                    <div class="tipo-card-icone">
                        ◈
                    </div>

                    <span class="tipo-card-id">

                        ID
                        <?php
                        echo (int) $tipo["id_tipo_conteudo"];
                        ?>

                    </span>

                </div>


                <h2>
                    <?php
                    echo htmlspecialchars(
                        $tipo["nome"]
                    );
                    ?>
                </h2>


                <?php if (!empty($tipo["descricao"])): ?>

                    <p class="tipo-card-descricao">

                        <?php
                        echo htmlspecialchars(
                            $tipo["descricao"]
                        );
                        ?>

                    </p>

                <?php else: ?>

                    <p class="tipo-card-descricao tipo-sem-descricao">
                        Sem descrição.
                    </p>

                <?php endif; ?>


                <div class="tipo-acoes">


                    <!-- EDITAR -->

                    <form
                        action="editar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $tipo["id_tipo_conteudo"];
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
                        data-confirmar="Tem certeza que deseja excluir este tipo de conteúdo?"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $tipo["id_tipo_conteudo"];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-excluir-tipo"
                        >
                            Excluir
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<p class="tipos-voltar">

    <a href="../../index.php">
        ← Voltar ao início
    </a>

</p>


<?php $tituloPagina = "Tipos de Conteúdo";
$cssPagina = "administracao.css";

require_once "../template/header.php"; ?>