<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Favorito.php";

class FavoritoDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }


    // Adiciona um vídeo aos favoritos
    public function favoritar(Favorito $favorito)
    {
        $sql = "INSERT INTO favorito
                (id_usuario, id_video)
                VALUES (?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $id_usuario = $favorito->getIdUsuario();
        $id_video = $favorito->getIdVideo();

        $stmt->bind_param(
            "ii",
            $id_usuario,
            $id_video
        );

        return $stmt->execute();
    }


    // Remove um vídeo dos favoritos
    public function remover($id_usuario, $id_video)
    {
        $sql = "DELETE FROM favorito
                WHERE id_usuario = ?
                AND id_video = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id_usuario,
            $id_video
        );

        return $stmt->execute();
    }


    // Verifica se determinado vídeo já foi favoritado
    public function verificarFavorito($id_usuario, $id_video)
    {
        $sql = "SELECT *
                FROM favorito
                WHERE id_usuario = ?
                AND id_video = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id_usuario,
            $id_video
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }


    // Lista todos os favoritos de um usuário
    public function listarPorUsuario($id_usuario)
    {
        $sql = "SELECT
                    favorito.id_usuario,
                    favorito.id_video,
                    favorito.data_adicao,
                    video.titulo,
                    video.descricao,
                    video.url_video,
                    video.caminho_arquivo,
                    video.id_categoria,
                    video.id_tipo_conteudo
                FROM favorito
                INNER JOIN video
                    ON favorito.id_video = video.id_video
                WHERE favorito.id_usuario = ?
                ORDER BY favorito.data_adicao DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_usuario
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        $favoritos = [];

        while ($dados = $resultado->fetch_assoc()) {
            $favoritos[] = $dados;
        }

        return $favoritos;
    }
}