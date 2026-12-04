<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/UsuarioController.php";

$usuarioController = new UsuarioController();

$usuarios = $usuarioController->listar();

require_once "../template/header.php";

?>


<section class="usuarios-cabecalho">

    <div>

        <span class="usuarios-icone">
            ◉
        </span>

        <h1>Usuários</h1>

        <p>
            Gerencie as contas cadastradas no NexusMedia.
        </p>

    </div>

    <a
        href="cadastrar.php"
        class="botao-principal"
    >
        + Novo usuário
    </a>

</section>


<?php if (empty($usuarios)): ?>

    <div class="estado-vazio usuario-vazio">

        <span class="usuario-vazio-icone">
            ◉
        </span>

        <h2>
            Nenhum usuário cadastrado
        </h2>

        <p>
            Cadastre um usuário para começar
            a utilizar o NexusMedia.
        </p>

        <a
            href="cadastrar.php"
            class="botao-principal"
        >
            Cadastrar usuário
        </a>

    </div>


<?php else: ?>

    <div class="usuarios-resultado">

        <p>
            <?php echo count($usuarios); ?>
            usuário(s) cadastrado(s)
        </p>

    </div>


    <div class="grade-usuarios">

        <?php foreach ($usuarios as $usuario): ?>

            <article class="usuario-card">


                <!-- TOPO -->

                <div class="usuario-card-topo">

                    <div class="usuario-avatar">

                        <?php

                        $nomeUsuario =
                            $usuario["nome"] ?? "";

                        echo htmlspecialchars(
                            strtoupper(
                                substr(
                                    $nomeUsuario,
                                    0,
                                    1
                                )
                            )
                        );

                        ?>

                    </div>


                    <span class="usuario-card-id">

                        ID

                        <?php
                        echo (int) $usuario["id_usuario"];
                        ?>

                    </span>

                </div>


                <!-- DADOS -->

                <h2>

                    <?php
                    echo htmlspecialchars(
                        $usuario["nome"]
                    );
                    ?>

                </h2>


                <p class="usuario-email">

                    <?php
                    echo htmlspecialchars(
                        $usuario["email"]
                    );
                    ?>

                </p>


                <div class="usuario-tipo">

                    <?php

                    $tipoConta =
                        $usuario["tipo_conta"];

                    if ($tipoConta === "administrador") {

                        echo "Administrador";

                    } else {

                        echo "Usuário";
                    }

                    ?>

                </div>


                <!-- AÇÕES -->

                <div class="usuario-acoes">


                    <!-- EDITAR -->

                    <form
                        action="editar.php"
                        method="GET"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $usuario["id_usuario"];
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
                        data-confirmar="Tem certeza que deseja excluir este usuário?"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?php
                            echo (int) $usuario["id_usuario"];
                            ?>"
                        >

                        <button
                            type="submit"
                            class="botao-excluir-usuario"
                        >
                            Excluir
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<p class="usuarios-voltar">

    <a href="../../index.php">
        ← Voltar ao início
    </a>

</p>


<?php $tituloPagina = "Usuários";
$cssPagina = "usuarios.css";

require_once "../template/header.php"; ?>