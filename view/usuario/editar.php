<?php

require_once __DIR__ . "/../../config/admin.php";
require_once __DIR__ . "/../../controller/UsuarioController.php";

$usuarioController = new UsuarioController();

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: listar.php");
    exit;
}

$id_usuario = (int) $_GET["id"];

$usuario = $usuarioController->buscarPorId(
    $id_usuario
);

if (!$usuario) {
    header("Location: listar.php");
    exit;
}

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $tipo_conta = $_POST["tipo_conta"] ?? "usuario";
    $ativo = (int) ($_POST["ativo"] ?? 1);

    if (!empty($nome) && !empty($email)) {

        if (
            $usuarioController->atualizar(
                $id_usuario,
                $nome,
                $email,
                $senha,
                $tipo_conta,
                $ativo
            )
        ) {

            $mensagem = "Usuário atualizado com sucesso!";
            $sucesso = true;

            $usuario = $usuarioController->buscarPorId(
                $id_usuario
            );

        } else {

            $mensagem = "Erro ao atualizar usuário.";
        }

    } else {

        $mensagem = "Preencha o nome e o e-mail.";
    }
}

require_once "../template/header.php";

?>


<section class="form-pagina-cabecalho">

    <div>

        <span class="form-pagina-icone">
            ◉
        </span>

        <h1>Editar usuário</h1>

        <p>
            Atualize as informações da conta selecionada.
        </p>

    </div>

</section>


<div class="form-pagina-container">

    <div class="form-pagina-card">


        <div class="edicao-identificador">

            <span>
                Usuário
            </span>

            <strong>
                #<?php echo $id_usuario; ?>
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


            <!-- NOME -->

            <div class="form-grupo">

                <label for="nome">
                    Nome
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?php
                    echo htmlspecialchars(
                        $usuario["nome"]
                    );
                    ?>"
                    required
                >

            </div>


            <!-- E-MAIL -->

            <div class="form-grupo">

                <label for="email">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php
                    echo htmlspecialchars(
                        $usuario["email"]
                    );
                    ?>"
                    required
                >

            </div>


            <!-- NOVA SENHA -->

            <div class="form-grupo">

                <label for="senha">
                    Nova senha
                </label>

                <div class="campo-senha">

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Deixe em branco para manter a senha atual"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="botao-mostrar-senha"
                        data-campo-senha="senha"
                        aria-label="Mostrar senha"
                    >
                        Mostrar
                    </button>

                </div>

                <small>
                    Preencha somente se desejar alterar
                    a senha deste usuário.
                </small>

            </div>


            <!-- TIPO DA CONTA -->

            <div class="form-grupo">

                <label for="tipo_conta">
                    Tipo de conta
                </label>

                <select
                    id="tipo_conta"
                    name="tipo_conta"
                >

                    <option
                        value="usuario"
                        <?php
                        if (
                            $usuario["tipo_conta"] === "usuario"
                        ) {
                            echo "selected";
                        }
                        ?>
                    >
                        Usuário
                    </option>

                    <option
                        value="administrador"
                        <?php
                        if (
                            $usuario["tipo_conta"] === "administrador"
                        ) {
                            echo "selected";
                        }
                        ?>
                    >
                        Administrador
                    </option>

                </select>

            </div>


            <!-- STATUS -->

            <div class="form-grupo">

                <label for="ativo">
                    Status da conta
                </label>

                <select
                    id="ativo"
                    name="ativo"
                >

                    <option
                        value="1"
                        <?php
                        if ($usuario["ativo"] == 1) {
                            echo "selected";
                        }
                        ?>
                    >
                        Ativo
                    </option>

                    <option
                        value="0"
                        <?php
                        if ($usuario["ativo"] == 0) {
                            echo "selected";
                        }
                        ?>
                    >
                        Inativo
                    </option>

                </select>

                <small>
                    Contas inativas permanecem cadastradas
                    no sistema.
                </small>

            </div>


            <!-- AÇÕES -->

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
        ← Voltar para Usuários
    </a>

</p>


<?php $tituloPagina = "Editar Usuário";
$cssPagina = "usuarios.css";

require_once "../template/header.php"; ?>