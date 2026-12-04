<?php

require_once __DIR__ . "/../model/Playlist.php";
require_once __DIR__ . "/../dao/PlaylistDAO.php";

class PlaylistController
{
    private $playlistDAO;


    public function __construct()
    {
        $this->playlistDAO =
            new PlaylistDAO();
    }


    /* ========================================
       CADASTRAR PLAYLIST
    ======================================== */

    public function cadastrar(
        $id_usuario,
        $nome,
        $descricao
    ) {

        $playlist =
            new Playlist();

        $playlist->setIdUsuario(
            $id_usuario
        );

        $playlist->setNome(
            $nome
        );

        $playlist->setDescricao(
            $descricao
        );


        return $this->playlistDAO
            ->cadastrar(
                $playlist
            );
    }


    /* ========================================
       LISTAR PLAYLISTS DO USUÁRIO
    ======================================== */

    public function listarPorUsuario(
        $id_usuario
    ) {

        return $this->playlistDAO
            ->listarPorUsuario(
                $id_usuario
            );
    }


    /* ========================================
       BUSCAR PLAYLIST DO USUÁRIO
    ======================================== */

    public function buscarPorIdEUsuario(
        $id_playlist,
        $id_usuario
    ) {

        return $this->playlistDAO
            ->buscarPorIdEUsuario(
                $id_playlist,
                $id_usuario
            );
    }


    /* ========================================
       ATUALIZAR PLAYLIST
    ======================================== */

    public function atualizar(
        $id_playlist,
        $id_usuario,
        $nome,
        $descricao
    ) {

        /*
         * Primeiro confirma que
         * a playlist pertence ao usuário.
         */

        $playlistExistente =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlistExistente) {
            return false;
        }


        $playlist =
            new Playlist();


        $playlist->setIdPlaylist(
            $id_playlist
        );

        $playlist->setIdUsuario(
            $id_usuario
        );

        $playlist->setNome(
            $nome
        );

        $playlist->setDescricao(
            $descricao
        );


        return $this->playlistDAO
            ->atualizar(
                $playlist
            );
    }


    /* ========================================
       EXCLUIR PLAYLIST
    ======================================== */

    public function excluir(
        $id_playlist,
        $id_usuario
    ) {

        /*
         * Confirma propriedade antes
         * de permitir exclusão.
         */

        $playlist =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlist) {
            return false;
        }


        return $this->playlistDAO
            ->excluir(
                $id_playlist,
                $id_usuario
            );
    }


    /* ========================================
       ADICIONAR VÍDEO À PLAYLIST
    ======================================== */

    public function adicionarVideo(
        $id_playlist,
        $id_video,
        $id_usuario
    ) {

        /*
         * Usuário precisa ser proprietário
         * da playlist.
         */

        $playlist =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlist) {
            return false;
        }


        /*
         * Evita duplicação.
         */

        $videoExistente =
            $this->playlistDAO
                ->verificarVideo(
                    $id_playlist,
                    $id_video
                );


        if ($videoExistente) {
            return false;
        }


        return $this->playlistDAO
            ->adicionarVideo(
                $id_playlist,
                $id_video
            );
    }


    /* ========================================
       REMOVER VÍDEO DA PLAYLIST
    ======================================== */

    public function removerVideo(
        $id_playlist,
        $id_video,
        $id_usuario
    ) {

        /*
         * Primeiro verifica se a playlist
         * pertence ao usuário.
         */

        $playlist =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlist) {
            return false;
        }


        return $this->playlistDAO
            ->removerVideo(
                $id_playlist,
                $id_video
            );
    }


    /* ========================================
       LISTAR VÍDEOS DA PLAYLIST
    ======================================== */

    public function listarVideos(
        $id_playlist,
        $id_usuario
    ) {

        /*
         * Não basta conhecer id_playlist.
         * A playlist precisa pertencer
         * ao usuário autenticado.
         */

        $playlist =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlist) {

            return [];
        }


        return $this->playlistDAO
            ->listarVideos(
                $id_playlist
            );
    }


    /* ========================================
       VERIFICAR VÍDEO
    ======================================== */

    public function verificarVideo(
        $id_playlist,
        $id_video,
        $id_usuario
    ) {

        $playlist =
            $this->playlistDAO
                ->buscarPorIdEUsuario(
                    $id_playlist,
                    $id_usuario
                );


        if (!$playlist) {
            return false;
        }


        return $this->playlistDAO
            ->verificarVideo(
                $id_playlist,
                $id_video
            );
    }
}