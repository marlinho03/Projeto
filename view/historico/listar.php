<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/HistoricoController.php";

$historicoController = new HistoricoController();

$id_usuario = $_SESSION["usuario_id"];

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["remover_historico"])
) {

    $id_video = (int) ($_POST["id_video"] ?? 0);

    if ($id_video > 0) {

        $historicoController->remover(
            $id_usuario,
            $id_video
        );
    }

    header("Location: listar.php");
    exit;
}

/* LIMPAR TODO O HISTÓRICO */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["limpar_historico"])
) {

    $historicoController->limpar(
        $id_usuario
    );

    header("Location: listar.php");
    exit;
}

$historico = $historicoController->listarPorUsuario(
    $id_usuario
);

require_once "../template/header.php";

?>

<main class="container">

    <section class="historico-cabecalho">

        <div>

            <span class="historico-icone">
                ◷
            </span>

            <h1>Meu Histórico</h1>

            <p>
                Continue assistindo aos conteúdos
                acessados recentemente.
            </p>

        </div>


        <?php if (!empty($historico)): ?>

            <form
                method="POST"
                data-confirmar="Deseja realmente limpar todo o histórico? Esta ação removerá todos os vídeos do histórico."
            >

                <button
                    type="submit"
                    name="limpar_historico"
                    class="botao-limpar-historico"
                >
                    Limpar histórico
                </button>

            </form>

        <?php endif; ?>

    </section>


    <?php if (empty($historico)): ?>

        <div class="estado-vazio historico-vazio">

            <span class="historico-vazio-icone">
                ◷
            </span>

            <h2>
                Seu histórico está vazio
            </h2>

            <p>
                Os vídeos que você assistir aparecerão aqui
                para que possa encontrá-los novamente.
            </p>

            <a
                href="../video/listar.php"
                class="botao-principal"
            >
                Explorar vídeos
            </a>

        </div>


    <?php else: ?>

        <div class="historico-resultado">

            <p>
                <?php echo count($historico); ?>
                vídeo(s) no histórico
            </p>

        </div>


        <div class="grade-historico">

            <?php foreach ($historico as $item): ?>

                <article class="historico-card">


                    <!-- CAPA -->

                    <div class="historico-card-capa">

                        <span>
                            ▶
                        </span>

                    </div>


                    <!-- CONTEÚDO -->

                    <div class="historico-card-conteudo">

                        <h2>
                            <?php
                            echo htmlspecialchars(
                                $item["titulo"]
                            );
                            ?>
                        </h2>


                        <?php if (!empty($item["descricao"])): ?>

                            <p class="historico-card-descricao">

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $item["descricao"]
                                    )
                                );
                                ?>

                            </p>

                        <?php endif; ?>


                        <div class="historico-data">

                            <span>
                                Última visualização
                            </span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $item["data_visualizacao"]
                                );
                                ?>
                            </strong>

                        </div>


                        <!-- AÇÕES -->

                        <div class="acoes-historico">


                            <!-- ASSISTIR NOVAMENTE -->

                            <form
                                action="../video/visualizar.php"
                                method="GET"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php
                                        echo (int) $item["id_video"];
                                    ?>"
                                >

                                <button
                                    type="submit"
                                    class="botao-assistir"
                                >
                                    ▶ Assistir novamente
                                </button>

                            </form>


                            <!-- REMOVER -->

                            <form
                                method="POST"
                                data-confirmar="Deseja remover este vídeo do histórico?"
                            >

                                <input
                                    type="hidden"
                                    name="id_video"
                                    value="<?php
                                        echo (int) $item["id_video"];
                                    ?>"
                                >

                                <button
                                    type="submit"
                                    name="remover_historico"
                                    class="botao-remover-historico"
                                >
                                    Remover
                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <p class="historico-voltar">

        <a href="../video/listar.php">
            ← Voltar para vídeos
        </a>

    </p>

</main>

<?php 
$tituloPagina = "Meu Histórico";
$cssPagina = "historico.css";
require_once "../template/header.php";
?>