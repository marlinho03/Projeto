<?php

require_once "../../controller/UsuarioController.php";

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuarioController = new UsuarioController();

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $tipo_conta = "usuario";

    if (
        !empty($nome) &&
        !empty($email) &&
        !empty($senha)
    ) {

        if (
            $usuarioController->cadastrar(
                $nome,
                $email,
                $senha,
                $tipo_conta
            )
        ) {

            $mensagem = "Usuário cadastrado com sucesso!";
            $sucesso = true;

        } else {

            $mensagem = "Erro ao cadastrar usuário.";
        }

    } else {

        $mensagem = "Preencha todos os campos obrigatórios.";
    }
}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        NexusMedia - Cadastrar Usuário
    </title>

    <link
        rel="stylesheet"
        href="../../assets/css/base.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/components.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/pages/autenticacao.css"
    >

    <!-- legado temporário -->
    <link
        rel="stylesheet"
        href="../../assets/css/style.css"
    >

</head>

<body class="pagina-cadastro">


<main class="cadastro-container">


    <!-- =========================
         APRESENTAÇÃO
    ========================== -->

    <section class="cadastro-apresentacao">

        <a
            href="../../index.php"
            class="cadastro-logo"
        >

            <span>▶</span>
            NexusMedia

        </a>

        <div class="nexus-mascote-container">

            <img
                src="../../assets/img/Caminhada do Cristal Azul.gif"
                alt="Mascote NexusMedia"
                class="nexus-mascote"
            >

            <div class="nexus-balao" id="nexus-balao-cadastro">

                Não possui uma conta?, aí não zé!

            </div>

        </div>


        <div class="cadastro-apresentacao-conteudo">

            <span class="cadastro-destaque">
                Crie sua conta
            </span>

            <h1>
                Organize vídeos,
                ideias e conhecimento.
            </h1>

            <p>
                Faça parte do NexusMedia e tenha acesso
                aos seus vídeos, anotações, favoritos
                e histórico em um único ambiente.
            </p>

        </div>

    </section>


    <!-- =========================
         FORMULÁRIO
    ========================== -->

    <section class="cadastro-area">

        <div class="cadastro-card">


            <div class="cadastro-card-cabecalho">

                <span class="cadastro-card-icone">
                    +
                </span>

                <h2>
                    Criar usuário
                </h2>

                <p>
                    Preencha os dados abaixo para cadastrar
                    uma nova conta.
                </p>

            </div>


            <!-- MENSAGEM -->

            <?php if (!empty($mensagem)): ?>

                <div
                    class="<?php
                    echo $sucesso
                        ? "cadastro-sucesso"
                        : "cadastro-erro";
                    ?>"
                >

                    <?php
                    echo htmlspecialchars(
                        $mensagem
                    );
                    ?>

                </div>

            <?php endif; ?>


            <!-- FORMULÁRIO -->

            <form
                method="POST"
                class="cadastro-form"
            >


                <!-- NOME -->

                <div class="cadastro-campo">

                    <label for="nome">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite o nome"
                        autocomplete="name"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["nome"] ?? ""
                        );
                        ?>"
                        required
                    >

                </div>


                <!-- E-MAIL -->

                <div class="cadastro-campo">

                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="seuemail@exemplo.com"
                        autocomplete="email"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST["email"] ?? ""
                        );
                        ?>"
                        required
                    >

                </div>


                <!-- SENHA -->

                <div class="cadastro-campo">

                    <label for="senha">
                        Senha
                    </label>

                    <div class="campo-senha">

                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Crie uma senha"
                            autocomplete="new-password"
                            required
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

                </div>


                


                <!-- BOTÃO -->

                <button
                    type="submit"
                    class="cadastro-botao"
                >
                    Criar nova conta
                </button>

            </form>


            <!-- LINKS -->

            <div class="cadastro-links">

                <a href="login.php">
                    ← Voltar para o login
                </a>

                <a href="../../index.php">
                    Ir para o início
                </a>

            </div>


        </div>

    </section>


</main>


<!-- JAVASCRIPT -->

<script src="../../assets/js/script.js"></script>


</body>

</html>