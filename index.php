<?php

session_start();

$usuarioLogado =
    isset($_SESSION["usuario_id"]);

$tituloPagina = "Início";
$cssPagina = "home.css";

require_once __DIR__ . "/view/template/header.php";

?>


<main class="home-container">


    <!-- HERO -->

    <section class="home-hero">

        <div class="home-hero-conteudo">

            <div class="home-logo-destaque">

                <img
                    src="/nexusmedia/assets/img/logo-nexusmedia.png"
                    alt="NexusMedia"
                    class="home-logo-imagem"
                >

            </div>

            <h1>
                Central de Vídeos e ambiente integrado.
            </h1>

            <p>
                Assista aos conteúdos,
                organize seus vídeos,
                salve favoritos,
                acompanhe o histórico
                e registre anotações.
            </p>


            <?php if ($usuarioLogado): ?>

                <a
                    href="/nexusmedia/view/video/listar.php"
                    class="botao-principal"
                >
                    Explorar vídeos
                </a>

            <?php else: ?>

                <a
                    href="/nexusmedia/view/usuario/login.php"
                    class="botao-principal"
                >
                    Entrar no NexusMedia
                </a>

            <?php endif; ?>

        </div>

    </section>


    <?php if ($usuarioLogado): ?>


        <!-- ACESSOS RÁPIDOS -->

        <section class="home-secao">

            <h2>
                Continue explorando
            </h2>

            <p class="home-subtitulo">
                Acesse rapidamente os principais recursos.
            </p>


            <div class="home-cards">


                <!-- VÍDEOS -->

                <a
                    href="/nexusmedia/view/video/listar.php"
                    class="home-card"
                >

                    <span class="home-card-icone">
                        ▶
                    </span>

                    <h3>
                        Explorar vídeos
                    </h3>

                    <p>
                        Pesquise e filtre conteúdos.
                    </p>

                </a>


                <!-- PLAYLISTS -->

                <a
                    href="/nexusmedia/view/playlist/listar.php"
                    class="home-card"
                >

                    <span class="home-card-icone">
                        ▤
                    </span>

                    <h3>
                        Minhas playlists
                    </h3>

                    <p>
                        Organize seus vídeos em coleções.
                    </p>

                </a>


                <!-- FAVORITOS -->

                <a
                    href="/nexusmedia/view/favorito/listar.php"
                    class="home-card"
                >

                    <span class="home-card-icone">
                        ★
                    </span>

                    <h3>
                        Meus Favoritos
                    </h3>

                    <p>
                        Encontre rapidamente os vídeos salvos.
                    </p>

                </a>


                <!-- HISTÓRICO -->

                <a
                    href="/nexusmedia/view/historico/listar.php"
                    class="home-card"
                >

                    <span class="home-card-icone">
                        ◷
                    </span>

                    <h3>
                        Meu Histórico
                    </h3>

                    <p>
                        Continue assistindo conteúdos recentes.
                    </p>

                </a>

            </div>

        </section>


        <!-- ADMINISTRADOR -->

        <?php if (
            isset($_SESSION["usuario_tipo"]) &&
            $_SESSION["usuario_tipo"] === "administrador"
        ): ?>

            <section
                class="home-secao home-organizacao"
            >

                <h2>
                    Administração
                </h2>

                <p>
                    Gerencie categorias, tipos de conteúdo
                    e usuários do NexusMedia.
                </p>


                <div class="home-acoes">

                    <a href="/nexusmedia/view/categoria/listar.php">
                        Categorias
                    </a>

                    <a href="/nexusmedia/view/tipo_conteudo/listar.php">
                        Tipos de Conteúdo
                    </a>

                    <a href="/nexusmedia/view/usuario/listar.php">
                        Usuários
                    </a>

                </div>

            </section>

        <?php endif; ?>


    <?php else: ?>


        <!-- VISITANTE -->

        <section class="home-secao">

            <h2>
                Uma plataforma para assistir e guardar memórias
            </h2>

            <p>
                Faça login para acessar vídeos,
                criar anotações,
                salvar favoritos,
                organizar playlists
                e acompanhar seu histórico.
            </p>

        </section>


    <?php endif; ?>


</main>


<?php

require_once __DIR__ . "/view/template/footer.php";

?>