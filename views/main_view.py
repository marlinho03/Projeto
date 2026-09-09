import tkinter as tk
from tkinter import ttk

from controllers.video_controller import VideoController


class MainView:

    def __init__(self, root):

        self.root = root

        self.root.title("VideoVault")
        self.root.geometry("1100x700")
        self.root.minsize(900, 600)

        self.controller = VideoController()

        self.video_atual = None

        self.criar_interface()

        self.carregar_videos()

    # =====================================================
    # INTERFACE
    # =====================================================

    def criar_interface(self):

        topo = tk.Frame(
            self.root,
            bg="#1f1f1f",
            height=60
        )

        topo.pack(fill="x")

        titulo = tk.Label(
            topo,
            text="🎬 VideoVault",
            font=("Arial", 20, "bold"),
            fg="white",
            bg="#1f1f1f"
        )

        titulo.pack(
            side="left",
            padx=20,
            pady=10
        )

        self.entrada_pesquisa = tk.Entry(
            topo,
            font=("Arial", 12),
            width=30
        )

        self.entrada_pesquisa.pack(
            side="right",
            padx=20
        )

        self.entrada_pesquisa.bind(
            "<KeyRelease>",
            self.pesquisar_videos
        )

        conteudo = tk.Frame(
            self.root
        )

        conteudo.pack(
            fill="both",
            expand=True
        )

        # =================================================
        # MENU
        # =================================================

        menu = tk.Frame(
            conteudo,
            width=200,
            bg="#292929"
        )

        menu.pack(
            side="left",
            fill="y"
        )

        tk.Label(
            menu,
            text="BIBLIOTECA",
            font=("Arial", 12, "bold"),
            fg="white",
            bg="#292929"
        ).pack(
            pady=(20, 10)
        )

        tk.Button(
            menu,
            text="📚 Todos os vídeos",
            command=self.carregar_videos,
            width=20
        ).pack(
            pady=5
        )

        tk.Label(
            menu,
            text="CATEGORIAS",
            font=("Arial", 12, "bold"),
            fg="white",
            bg="#292929"
        ).pack(
            pady=(20, 10)
        )

        self.frame_categorias = tk.Frame(
            menu,
            bg="#292929"
        )

        self.frame_categorias.pack()

        self.criar_categorias()

        # =================================================
        # ÁREA PRINCIPAL
        # =================================================

        principal = tk.Frame(
            conteudo
        )

        principal.pack(
            side="left",
            fill="both",
            expand=True
        )

        self.player = tk.Frame(
            principal,
            bg="black",
            height=300
        )

        self.player.pack(
            fill="x",
            padx=20,
            pady=20
        )

        self.player.pack_propagate(False)

        self.label_player = tk.Label(
            self.player,
            text="Selecione um vídeo da biblioteca",
            font=("Arial", 18),
            fg="white",
            bg="black"
        )

        self.label_player.place(
            relx=0.5,
            rely=0.5,
            anchor="center"
        )

        # =================================================
        # CONTROLES
        # =================================================

        controles = tk.Frame(
            principal
        )

        controles.pack(
            pady=5
        )

        tk.Button(
            controles,
            text="⏪",
            command=self.retroceder
        ).pack(
            side="left",
            padx=5
        )

        self.botao_play = tk.Button(
            controles,
            text="▶ Play",
            command=self.play_pause
        )

        self.botao_play.pack(
            side="left",
            padx=5
        )

        tk.Button(
            controles,
            text="⏩",
            command=self.avancar
        ).pack(
            side="left",
            padx=5
        )

        tk.Label(
            controles,
            text="🔊"
        ).pack(
            side="left",
            padx=(20, 5)
        )

        self.volume = tk.Scale(
            controles,
            from_=0,
            to=100,
            orient="horizontal"
        )

        self.volume.set(50)

        self.volume.pack(
            side="left"
        )

        tk.Button(
            controles,
            text="⛶ Tela cheia",
            command=self.tela_cheia
        ).pack(
            side="left",
            padx=20
        )

        self.progresso = ttk.Scale(
            principal,
            from_=0,
            to=100,
            orient="horizontal"
        )

        self.progresso.pack(
            fill="x",
            padx=30,
            pady=10
        )

        # =================================================
        # TABELA
        # =================================================

        tk.Label(
            principal,
            text="Vídeos cadastrados",
            font=("Arial", 14, "bold")
        ).pack(
            anchor="w",
            padx=20,
            pady=(15, 5)
        )

        colunas = (
            "titulo",
            "categoria",
            "duracao"
        )

        self.tabela_videos = ttk.Treeview(
            principal,
            columns=colunas,
            show="headings",
            height=10
        )

        self.tabela_videos.heading(
            "titulo",
            text="Título"
        )

        self.tabela_videos.heading(
            "categoria",
            text="Categoria"
        )

        self.tabela_videos.heading(
            "duracao",
            text="Duração (segundos)"
        )

        self.tabela_videos.column(
            "titulo",
            width=400
        )

        self.tabela_videos.column(
            "categoria",
            width=150
        )

        self.tabela_videos.column(
            "duracao",
            width=150
        )

        self.tabela_videos.pack(
            fill="both",
            expand=True,
            padx=20,
            pady=(0, 20)
        )

        self.tabela_videos.bind(
            "<Double-1>",
            self.selecionar_video
        )

    # =====================================================
    # VÍDEOS
    # =====================================================

    def mostrar_videos(self, videos):

        for item in self.tabela_videos.get_children():

            self.tabela_videos.delete(item)

        for video in videos:

            self.tabela_videos.insert(
                "",
                "end",
                values=(
                    video.titulo,
                    video.categoria,
                    video.duracao
                ),
                tags=(video.id_video,)
            )

    def carregar_videos(self):

        videos = self.controller.listar_videos()

        self.mostrar_videos(videos)

    def pesquisar_videos(self, event=None):

        texto = self.entrada_pesquisa.get()

        videos = self.controller.pesquisar_videos(
            texto
        )

        self.mostrar_videos(videos)

    # =====================================================
    # CATEGORIAS
    # =====================================================

    def criar_categorias(self):

        # As categorias serão carregadas posteriormente
        # através de um CategoryDAO/CategoryController.

        categorias = [
            ("Filmes", 1),
            ("Gameplay", 2),
            ("Outros", 3),
            ("Séries", 4),
            ("Tutoriais", 5)
        ]

        for nome, id_categoria in categorias:

            tk.Button(
                self.frame_categorias,
                text=nome,
                width=20,
                command=lambda id_categoria=id_categoria:
                    self.filtrar_categoria(id_categoria)
            ).pack(
                pady=3
            )

    def filtrar_categoria(self, id_categoria):

        videos = self.controller.listar_por_categoria(
            id_categoria
        )

        self.mostrar_videos(videos)

    # =====================================================
    # PLAYER
    # =====================================================

    def selecionar_video(self, event=None):

        selecionado = self.tabela_videos.selection()

        if not selecionado:
            return

        item = selecionado[0]

        valores = self.tabela_videos.item(
            item,
            "values"
        )

        titulo = valores[0]

        self.video_atual = titulo

        self.label_player.config(
            text="🎬 " + titulo
        )

    def play_pause(self):

        if not self.video_atual:

            self.label_player.config(
                text="Selecione um vídeo primeiro"
            )

            return

        texto = self.botao_play.cget(
            "text"
        )

        if texto == "▶ Play":

            self.botao_play.config(
                text="⏸ Pause"
            )

        else:

            self.botao_play.config(
                text="▶ Play"
            )

    def avancar(self):

        valor = self.progresso.get()

        self.progresso.set(
            min(valor + 10, 100)
        )

    def retroceder(self):

        valor = self.progresso.get()

        self.progresso.set(
            max(valor - 10, 0)
        )

    def tela_cheia(self):

        estado = self.root.attributes(
            "-fullscreen"
        )

        self.root.attributes(
            "-fullscreen",
            not estado
        )