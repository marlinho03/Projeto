<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/FavoritoController.php";

$favoritoController = new FavoritoController();

$id_usuario = $_SESSION["usuario_id"];


/* REMOVER FAVORITO */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["remover_favorito"])
) {

    $id_video = (int) ($_POST["id_video"] ?? 0);

    if ($id_video > 0) {

        $favoritoController->remover(
            $id_usuario,
            $id_video
        );
    }

    header("Location: listar.php");
    exit;
}


/* LISTAR FAVORITOS DO USUÁRIO */

$favoritos = $favoritoController->listarPorUsuario(
    $id_usuario
);

require_once "../template/header.php";

?>

<main class="container">

    <section class="favoritos-cabecalho">

        <div>
            <span class="favoritos-icone">★</span>

            <h1>Meus Favoritos</h1>

            <p>
                Seus vídeos preferidos reunidos em um só lugar.
            </p>
        </div>

        <a
            href="../video/listar.php"
            class="botao-principal"
        >
            Explorar vídeos
        </a>

    </section>


    <?php if (empty($favoritos)): ?>

        <div class="estado-vazio favoritos-vazio">

            <span class="favoritos-vazio-icone">
                ☆
            </span>

            <h2>
                Nenhum favorito ainda
            </h2>

            <p>
                Adicione vídeos aos favoritos para
                encontrá-los rapidamente depois.
            </p>

            <a
                href="../video/listar.php"
                class="botao-principal"
            >
                Explorar vídeos
            </a>

        </div>


    <?php else: ?>

        <div class="favoritos-resultado">

            <p>
                <?php echo count($favoritos); ?>
                vídeo(s) salvo(s)
            </p>

        </div>


        <div class="grade-favoritos">

            <?php foreach ($favoritos as $favorito): ?>

                <article class="favorito-card">


                    <!-- CAPA -->

                    <div class="favorito-card-capa">

                        <span>
                            ▶
                        </span>

                    </div>


                    <!-- CONTEÚDO -->

                    <div class="favorito-card-conteudo">

                        <div class="favorito-card-topo">

                            <h2>
                                <?php
                                echo htmlspecialchars(
                                    $favorito["titulo"]
                                );
                                ?>
                            </h2>

                            <span
                                class="favorito-estrela"
                                title="Favorito"
                            >
                                ★
                            </span>

                        </div>


                        <?php if (!empty($favorito["descricao"])): ?>

                            <p class="favorito-card-descricao">

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $favorito["descricao"]
                                    )
                                );
                                ?>

                            </p>

                        <?php endif; ?>


                        <small class="favorito-data">

                            Adicionado em:

                            <?php
                            echo htmlspecialchars(
                                $favorito["data_adicao"]
                            );
                            ?>

                        </small>


                        <!-- AÇÕES -->

                        <div class="acoes-favorito">


                            <!-- ASSISTIR -->

                            <form
                                action="../video/visualizar.php"
                                method="GET"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php
                                        echo (int) $favorito["id_video"];
                                    ?>"
                                >

                                <button
                                    type="submit"
                                    class="botao-assistir"
                                >
                                    ▶ Assistir
                                </button>

                            </form>


                            <!-- REMOVER -->

                            <form
                                method="POST"
                                data-confirmar="Deseja remover este vídeo dos favoritos?"
                            >

                                <input
                                    type="hidden"
                                    name="id_video"
                                    value="<?php
                                        echo (int) $favorito["id_video"];
                                    ?>"
                                >

                                <button
                                    type="submit"
                                    name="remover_favorito"
                                    class="botao-remover-favorito"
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


    <p class="favoritos-voltar">

        <a href="../video/listar.php">
            ← Voltar para vídeos
        </a>

    </p>

</main>

<?
$tituloPagina = "Meus Favoritos";
$cssPagina = "favoritos.css";

require_once "../template/header.php";
?>