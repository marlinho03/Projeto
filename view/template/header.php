<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?php
        echo isset($tituloPagina)
            ? htmlspecialchars($tituloPagina) . " - NexusMedia"
            : "NexusMedia";
        ?>
    </title>


    <!-- =====================================
     CSS GLOBAL
    ===================================== -->

    <link
        rel="stylesheet"
        href="/nexusmedia/assets/css/base.css"
    >

    <link
        rel="stylesheet"
        href="/nexusmedia/assets/css/layout.css"
    >

    <link
        rel="stylesheet"
        href="/nexusmedia/assets/css/components.css"
    >


    <!-- =====================================
        CSS ESPECÍFICO DA PÁGINA
    ===================================== -->

    <?php if (!empty($cssPagina)): ?>

        <link
            rel="stylesheet"
            href="/nexusmedia/assets/css/pages/<?php
            echo htmlspecialchars(
                $cssPagina,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>"
        >

    <?php endif; ?>


    <!-- =====================================
        CSS LEGADO (TEMPORÁRIO)
    ===================================== -->

    <link
        rel="stylesheet"
        href="/nexusmedia/assets/css/style.css"
    >

    <!-- =====================================
        JAVASCRIPT 
    ===================================== -->

    <script
        src="/nexusmedia/assets/js/script.js"
    ></script>

</head>

<body>

<header class="header">


    <!-- LOGO -->

    <a
        href="/nexusmedia/index.php"
        class="logo"
        aria-label="NexusMedia - Página inicial"
    >

        <img
            src="/nexusmedia/assets/img/logo-nexusmedia.png"
            alt="NexusMedia"
            class="logo-imagem"
        >

    </a>


    <!-- BOTÃO DO MENU MOBILE -->

    <button
        type="button"
        class="menu-toggle"
        id="menu-toggle"
        aria-label="Abrir menu"
        aria-expanded="false"
        aria-controls="menu-principal"
    >

        <span></span>
        <span></span>
        <span></span>

    </button>


    <!-- NAVEGAÇÃO -->

    <nav
        class="menu"
        id="menu-principal"
    >

        <div class="menu-links">


            <a href="/nexusmedia/view/video/listar.php">
                Vídeos
            </a>

            <?php if (isset($_SESSION["usuario_tipo"]) && 
            $_SESSION["usuario_tipo"] === "administrador"
            ): ?>
                <a href="/nexusmedia/view/categoria/listar.php">
                    Categorias
                </a>

                <a href="/nexusmedia/view/tipo_conteudo/listar.php">
                    Tipos
                </a>
            <?php endif; ?>


            <?php if (isset($_SESSION["usuario_id"])): ?>

                <a href="/nexusmedia/view/favorito/listar.php">
                    Favoritos
                </a>

                <a href="/nexusmedia/view/playlist/listar.php">
                    Playlists
                </a>

                <a href="/nexusmedia/view/historico/listar.php">
                    Histórico
                </a>
            
            <?php endif; ?>
                
            <?php if (
            isset($_SESSION["usuario_tipo"]) &&
            $_SESSION["usuario_tipo"] === "administrador"
            ): ?>
                <a href="/nexusmedia/view/usuario/listar.php">
                    Usuários
                </a>

            <?php endif; ?>

            

        </div>


        <!-- ÁREA DO USUÁRIO -->

        <?php if (isset($_SESSION["usuario_id"])): ?>

            <div class="menu-usuario">

                <div class="menu-avatar">

                    <?php

                    $nomeUsuario =
                        $_SESSION["usuario_nome"] ?? "";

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


                <div class="menu-usuario-info">

                    <span>
                        Olá,
                    </span>

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $_SESSION["usuario_nome"]
                        );
                        ?>

                    </strong>

                </div>


                <!-- LOGOUT -->

                <form
                    action="/nexusmedia/view/usuario/logout.php"
                    method="POST"
                    class="form-logout"
                >

                    <button
                        type="submit"
                        class="botao-logout"
                    >
                        Sair
                    </button>

                </form>

            </div>

        <?php endif; ?>

    </nav>

</header>


<main class="container">