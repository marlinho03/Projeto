<?php

session_start();

require_once "../../controller/UsuarioController.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $controller = new UsuarioController();

    $usuario = $controller->login(
        $email,
        $senha
    );


    if ($usuario) {

        $_SESSION["usuario_id"] =
            $usuario["id_usuario"];

        $_SESSION["usuario_nome"] =
            $usuario["nome"];

        $_SESSION["usuario_tipo"] =
            $usuario["tipo_conta"];

        header("Location: ../video/listar.php");
        exit;

    } else {

        $mensagem = "E-mail ou senha inválidos.";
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

    <title>NexusMedia - Login</title>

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

<body class="pagina-login">


    <main class="login-container">


        <!-- LADO VISUAL -->

        <section class="login-apresentacao">

            <a
                href="../../index.php"
                class="login-logo"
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

                <div class="nexus-balao" id="nexus-balao-login">

                    E ai, Entre e continue assistindo
                    seus vídeos!

                </div>

            </div>


            <div class="login-apresentacao-conteudo">

                <span class="login-destaque">
                    Vídeos + conhecimento
                </span>

                <h1>
                    Assista, organize
                    e registre suas ideias.
                </h1>

                <p>
                    Entre no NexusMedia para acessar seus vídeos,
                    criar anotações, salvar favoritos e acompanhar
                    seu histórico.
                </p>

            </div>

        </section>


        <!-- LOGIN -->

        <section class="login-area">

            <div class="login-card">

                <div class="login-card-cabecalho">

                    <span class="login-card-icone">
                        ▶
                    </span>

                    <h2>
                        Bem-vindo
                    </h2>

                    <p>
                        Entre com sua conta para continuar.
                    </p>

                </div>


                <?php if (!empty($mensagem)): ?>

                    <div class="login-erro">

                        <?php
                        echo htmlspecialchars(
                            $mensagem
                        );
                        ?>

                    </div>

                <?php endif; ?>


                <form
                    method="POST"
                    class="login-form"
                >

                    <div class="login-campo">

                        <label for="email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="seuemail@exemplo.com"
                            autocomplete="email"
                            required
                        >

                    </div>


                    <div class="login-campo">

                        <label for="senha">
                            Senha
                        </label>

                        <div class="campo-senha">

                            <input
                                type="password"
                                id="senha"
                                name="senha"
                                placeholder="Digite sua senha"
                                autocomplete="current-password"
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


                    <button
                        type="submit"
                        class="login-botao"
                    >
                        Entrar
                    </button>

                </form>

                <div class="login-cadastro">

                    <p>
                        Ainda não possui uma conta?
                    </p>

                    <a
                        href="cadastrar.php"
                        class="login-cadastro-botao"
                    >
                        Criar nova conta
                    </a>

                </div>


                <div class="login-voltar">

                    <a href="../../index.php">
                        ← Voltar para o início
                    </a>

                </div>

            </div>

        </section>


    </main>

    <script src="../../assets/js/script.js"></script>

</body>

</html>