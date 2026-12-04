<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Playlist.php";

class PlaylistDAO
{
    private $conexao;


    public function __construct()
    {
        $database = new Database();

        $this->conexao =
            $database->conectar();
    }


    /* ========================================
       CADASTRAR PLAYLIST
    ======================================== */

    public function cadastrar(Playlist $playlist)
    {
        $sql = "INSERT INTO playlist
                (
                    id_usuario,
                    nome,
                    descricao
                )
                VALUES (?, ?, ?)";

        $stmt =
            $this->conexao->prepare($sql);

        $id_usuario =
            $playlist->getIdUsuario();

        $nome =
            $playlist->getNome();

        $descricao =
            $playlist->getDescricao();


        $stmt->bind_param(
            "iss",
            $id_usuario,
            $nome,
            $descricao
        );


        return $stmt->execute();
    }


    /* ========================================
       LISTAR PLAYLISTS DO USUÁRIO
    ======================================== */

    public function listarPorUsuario($id_usuario)
    {
        $sql = "SELECT
                    playlist.id_playlist,
                    playlist.id_usuario,
                    playlist.nome,
                    playlist.descricao,
                    playlist.data_criacao,

                    COUNT(
                        playlist_video.id_video
                    ) AS total_videos

                FROM playlist

                LEFT JOIN playlist_video
                    ON playlist.id_playlist =
                       playlist_video.id_playlist

                WHERE playlist.id_usuario = ?

                GROUP BY
                    playlist.id_playlist,
                    playlist.id_usuario,
                    playlist.nome,
                    playlist.descricao,
                    playlist.data_criacao

                ORDER BY
                    playlist.data_criacao DESC";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "i",
            $id_usuario
        );


        $stmt->execute();


        $resultado =
            $stmt->get_result();


        $playlists = [];


        while (
            $dados =
                $resultado->fetch_assoc()
        ) {

            $playlists[] = $dados;
        }


        return $playlists;
    }


    /* ========================================
       BUSCAR PLAYLIST DO USUÁRIO
    ======================================== */

    public function buscarPorIdEUsuario(
        $id_playlist,
        $id_usuario
    ) {

        $sql = "SELECT *
                FROM playlist

                WHERE id_playlist = ?
                AND id_usuario = ?

                LIMIT 1";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "ii",
            $id_playlist,
            $id_usuario
        );


        $stmt->execute();


        $resultado =
            $stmt->get_result();


        return $resultado->fetch_assoc();
    }


    /* ========================================
       ATUALIZAR PLAYLIST
    ======================================== */

    public function atualizar(Playlist $playlist)
    {
        $sql = "UPDATE playlist

                SET
                    nome = ?,
                    descricao = ?

                WHERE id_playlist = ?
                AND id_usuario = ?";


        $stmt =
            $this->conexao->prepare($sql);


        $nome =
            $playlist->getNome();

        $descricao =
            $playlist->getDescricao();

        $id_playlist =
            $playlist->getIdPlaylist();

        $id_usuario =
            $playlist->getIdUsuario();


        $stmt->bind_param(
            "ssii",
            $nome,
            $descricao,
            $id_playlist,
            $id_usuario
        );


        return $stmt->execute();
    }


    /* ========================================
       EXCLUIR PLAYLIST
    ======================================== */

    public function excluir(
        $id_playlist,
        $id_usuario
    ) {

        /*
         * Primeiro removemos as relações
         * playlist ↔ vídeo.
         */

        $sqlVideos =
            "DELETE FROM playlist_video
             WHERE id_playlist = ?";


        $stmtVideos =
            $this->conexao->prepare(
                $sqlVideos
            );


        $stmtVideos->bind_param(
            "i",
            $id_playlist
        );


        if (!$stmtVideos->execute()) {
            return false;
        }


        /*
         * Depois removemos a playlist,
         * exigindo também o proprietário.
         */

        $sqlPlaylist =
            "DELETE FROM playlist

             WHERE id_playlist = ?
             AND id_usuario = ?";


        $stmtPlaylist =
            $this->conexao->prepare(
                $sqlPlaylist
            );


        $stmtPlaylist->bind_param(
            "ii",
            $id_playlist,
            $id_usuario
        );


        return $stmtPlaylist->execute();
    }


    /* ========================================
       VERIFICAR VÍDEO NA PLAYLIST
    ======================================== */

    public function verificarVideo(
        $id_playlist,
        $id_video
    ) {

        $sql = "SELECT *
                FROM playlist_video

                WHERE id_playlist = ?
                AND id_video = ?

                LIMIT 1";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "ii",
            $id_playlist,
            $id_video
        );


        $stmt->execute();


        $resultado =
            $stmt->get_result();


        return $resultado->fetch_assoc();
    }


    /* ========================================
       ADICIONAR VÍDEO
    ======================================== */

    public function adicionarVideo(
        $id_playlist,
        $id_video
    ) {

        /*
         * Evita tentativa desnecessária
         * de inserir duplicado.
         *
         * A chave primária composta do banco
         * também protege contra duplicações.
         */

        if (
            $this->verificarVideo(
                $id_playlist,
                $id_video
            )
        ) {

            return false;
        }


        $sql = "INSERT INTO playlist_video
                (
                    id_playlist,
                    id_video
                )
                VALUES (?, ?)";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "ii",
            $id_playlist,
            $id_video
        );


        return $stmt->execute();
    }


    /* ========================================
       REMOVER VÍDEO
    ======================================== */

    public function removerVideo(
        $id_playlist,
        $id_video
    ) {

        $sql = "DELETE FROM playlist_video

                WHERE id_playlist = ?
                AND id_video = ?";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "ii",
            $id_playlist,
            $id_video
        );


        return $stmt->execute();
    }


    /* ========================================
       LISTAR VÍDEOS DA PLAYLIST
    ======================================== */

    public function listarVideos($id_playlist)
    {
        $sql = "SELECT
                    video.id_video,
                    video.id_categoria,
                    video.id_tipo_conteudo,
                    video.id_usuario,
                    video.titulo,
                    video.descricao,
                    video.caminho_arquivo,
                    video.url_video,
                    video.duracao,
                    video.visualizacoes,
                    video.data_cadastro,
                    video.ativo,
                    playlist_video.data_adicao

                FROM playlist_video

                INNER JOIN video
                    ON playlist_video.id_video =
                       video.id_video

                WHERE playlist_video.id_playlist = ?

                ORDER BY
                    playlist_video.data_adicao DESC";


        $stmt =
            $this->conexao->prepare($sql);


        $stmt->bind_param(
            "i",
            $id_playlist
        );


        $stmt->execute();


        $resultado =
            $stmt->get_result();


        $videos = [];


        while (
            $dados =
                $resultado->fetch_assoc()
        ) {

            $videos[] = $dados;
        }


        return $videos;
    }
}