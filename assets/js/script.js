console.log("JavaScript do NexusMedia carregado!");

// ========================================
// CONFIRMAÇÕES
// ========================================

document.addEventListener(
    "submit",
    function (evento) {

        const formulario =
            evento.target.closest(
                "form[data-confirmar]"
            );

        if (!formulario) {
            return;
        }

        if (
            !confirm(
                formulario.dataset.confirmar
            )
        ) {

            evento.preventDefault();
        }

    }
);


// ========================================
// THUMBNAILS INDISPONÍVEIS
// ========================================

function marcarThumbnailIndisponivel(imagem)
{
    if (
        imagem.tagName === "IMG" &&
        imagem.classList.contains(
            "video-card-thumbnail"
        ) &&
        imagem.parentElement
    ) {

        imagem.parentElement.classList.add(
            "thumbnail-indisponivel"
        );
    }
}


document.addEventListener(
    "error",
    function (evento) {

        marcarThumbnailIndisponivel(
            evento.target
        );

    },
    true
);


// ========================================
// DOM READY
// ========================================

document.addEventListener(
    "DOMContentLoaded",
    function () {

        // ====================================
        // THUMBNAILS
        // ====================================

        document
            .querySelectorAll(
                ".video-card-thumbnail"
            )
            .forEach(function (imagem) {

                if (
                    imagem.complete &&
                    imagem.naturalWidth === 0
                ) {

                    marcarThumbnailIndisponivel(
                        imagem
                    );
                }

            });


        // ====================================
        // MENU MOBILE
        // ====================================

        const botaoMenu =
            document.getElementById(
                "menu-toggle"
            );

        const menu =
            document.getElementById(
                "menu-principal"
            );


        if (botaoMenu && menu) {

            botaoMenu.addEventListener(
                "click",
                function () {

                    const aberto =
                        menu.classList.toggle(
                            "aberto"
                        );

                    botaoMenu.classList.toggle(
                        "ativo",
                        aberto
                    );

                    botaoMenu.setAttribute(
                        "aria-expanded",
                        aberto
                            ? "true"
                            : "false"
                    );

                }
            );


            const linksMenu =
                menu.querySelectorAll("a");


            linksMenu.forEach(function (link) {

                link.addEventListener(
                    "click",
                    function () {

                        if (
                            window.innerWidth <= 900
                        ) {

                            menu.classList.remove(
                                "aberto"
                            );

                            botaoMenu.classList.remove(
                                "ativo"
                            );

                            botaoMenu.setAttribute(
                                "aria-expanded",
                                "false"
                            );
                        }

                    }
                );

            });

        }


        // ====================================
        // MOSTRAR / OCULTAR SENHA
        // ====================================

        const botoesSenha =
            document.querySelectorAll(
                ".botao-mostrar-senha"
            );

        botoesSenha.forEach(function (botao) {

            botao.addEventListener(
                "click",
                function () {

                    const idCampo =
                        botao.dataset.campoSenha;

                    const campoSenha =
                        document.getElementById(
                            idCampo
                        );

                    if (!campoSenha) {
                        return;
                    }

                    if (
                        campoSenha.type ===
                        "password"
                    ) {

                        campoSenha.type =
                            "text";

                        botao.textContent =
                            "Ocultar";

                    } else {

                        campoSenha.type =
                            "password";

                        botao.textContent =
                            "Mostrar";
                    }

                }
            );

        });


        // ====================================
        // ORIGEM DO VÍDEO
        // ====================================

        const opcoesOrigem =
            document.querySelectorAll(
                ".origem-video-radio"
            );

        const campoInternet =
            document.getElementById(
                "origem-internet"
            );

        const campoLocal =
            document.getElementById(
                "origem-local"
            );


        function atualizarOrigemVideo()
        {
            if (
                opcoesOrigem.length === 0 ||
                !campoInternet ||
                !campoLocal
            ) {

                return;
            }

            const origemSelecionada =
                document.querySelector(
                    ".origem-video-radio:checked"
                );

            if (!origemSelecionada) {
                return;
            }

            if (
                origemSelecionada.value ===
                "internet"
            ) {

                campoInternet.hidden =
                    false;

                campoLocal.hidden =
                    true;

            } else {

                campoInternet.hidden =
                    true;

                campoLocal.hidden =
                    false;

            }

        }

        opcoesOrigem.forEach(
            function (opcao) {

                opcao.addEventListener(
                    "change",
                    atualizarOrigemVideo
                );

            }
        );

        atualizarOrigemVideo();


        // ====================================
        // TIMESTAMP AUTOMÁTICO
        // ====================================

        const videoPlayer =
            document.getElementById(
                "videoPlayer"
            );

        const campoTimestamp =
            document.getElementById(
                "timestamp_video"
            );

        const exibicaoTimestamp =
            document.getElementById(
                "timestamp_exibicao"
            );


        function formatarTempo(segundos)
        {
            segundos =
                Math.floor(segundos);

            const horas =
                String(
                    Math.floor(
                        segundos / 3600
                    )
                ).padStart(
                    2,
                    "0"
                );

            const minutos =
                String(
                    Math.floor(
                        (
                            segundos %
                            3600
                        ) / 60
                    )
                ).padStart(
                    2,
                    "0"
                );

            const segundosRestantes =
                String(
                    segundos % 60
                ).padStart(
                    2,
                    "0"
                );

            return (
                horas +
                ":" +
                minutos +
                ":" +
                segundosRestantes
            );
        }


        if (
            videoPlayer &&
            campoTimestamp &&
            exibicaoTimestamp
        ) {

            videoPlayer.addEventListener(
                "timeupdate",
                function () {

                    const tempoAtual =
                        Math.floor(
                            videoPlayer.currentTime
                        );

                    campoTimestamp.value =
                        tempoAtual;

                    exibicaoTimestamp.textContent =
                        formatarTempo(
                            tempoAtual
                        );

                }
            );

        }


        // ====================================
        // TIMESTAMP CLICÁVEL
        // ====================================

        const linksTimestamp =
            document.querySelectorAll(
                ".timestamp-link"
            );

        linksTimestamp.forEach(
            function (link) {

                link.addEventListener(
                    "click",
                    function (e) {

                        e.preventDefault();

                        const video =
                            document.getElementById(
                                "videoPlayer"
                            );

                        if (!video) {
                            return;
                        }

                        const tempo =
                            parseInt(
                                this.dataset.time
                            );

                        video.currentTime =
                            tempo;

                        video.play();

                        video.scrollIntoView({
                            behavior: "smooth",
                            block: "center"
                        });

                    }
                );

            }
        );


        // ====================================
        // MASCOTE NEXUS
        // ====================================

        const balaoLogin =
            document.getElementById(
                "nexus-balao-login"
            );

        if (balaoLogin) {

            const frases = [

                "E aí? Entre e continue assistindo seus vídeos.",

                "Gosto de videos longos.",

                "Suas playlists estão esperando por você.",

                "Esse site tá com uma cara nova ou é impressão minha?",

                "Eu não sou um bot",

                "Organize suas ideias aqui",

                "Sim eu não saio do lugar :( ",

                "Você é um visitante? ",

                "Eu não sou o ADM ",

                "Apoie de alguma forma ",

                "Trolls da internet, estão aí? ",

                "Trabalho o dia inteiro"

            ];

            let indice = 0;

            setInterval(function () {

                indice =
                    (indice + 1) %
                    frases.length;

                balaoLogin.textContent =
                    frases[indice];

            }, 5000);

        }


        const balaoCadastro =
            document.getElementById(
                "nexus-balao-cadastro"
            );

        if (balaoCadastro) {

            const frases = [

                "Ainda não possui uma conta?",

                "Cadastre-se e organize seus vídeos.",

                "Crie playlists e favoritos.",

                "Faça anotações em momentos importantes."

            ];

            let indice = 0;

            setInterval(function () {

                indice =
                    (indice + 1) %
                    frases.length;

                balaoCadastro.textContent =
                    frases[indice];

            }, 5000);

        }

    }
);