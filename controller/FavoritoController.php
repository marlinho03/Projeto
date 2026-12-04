<?php

require_once __DIR__ . "/../model/Favorito.php";
require_once __DIR__ . "/../dao/FavoritoDAO.php";

class FavoritoController
{
    private $favoritoDAO;

    public function __construct()
    {
        $this->favoritoDAO = new FavoritoDAO();
    }


    // Adiciona um vídeo aos favoritos
    public function favoritar($id_usuario, $id_video)
    {
        // Evita tentar cadastrar o mesmo favorito novamente
        $favoritoExistente = $this->favoritoDAO->verificarFavorito(
            $id_usuario,
            $id_video
        );

        if ($favoritoExistente) {
            return false;
        }

        $favorito = new Favorito();

        $favorito->setIdUsuario($id_usuario);
        $favorito->setIdVideo($id_video);

        return $this->favoritoDAO->favoritar($favorito);
    }


    // Remove um vídeo dos favoritos
    public function remover($id_usuario, $id_video)
    {
        return $this->favoritoDAO->remover(
            $id_usuario,
            $id_video
        );
    }


    // Verifica se o vídeo pertence aos favoritos do usuário
    public function verificarFavorito($id_usuario, $id_video)
    {
        return $this->favoritoDAO->verificarFavorito(
            $id_usuario,
            $id_video
        );
    }


    // Lista todos os favoritos do usuário
    public function listarPorUsuario($id_usuario)
    {
        return $this->favoritoDAO->listarPorUsuario(
            $id_usuario
        );
    }
}