<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Historico.php";

class HistoricoDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }


    // Verifica se o vídeo já existe no histórico do usuário
    public function buscarPorUsuarioEVideo($id_usuario, $id_video)
    {
        $sql = "SELECT *
                FROM historico
                WHERE id_usuario = ?
                AND id_video = ?
                LIMIT 1";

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


    // Registra um vídeo no histórico
    public function registrar(Historico $historico)
    {
        $id_usuario = $historico->getIdUsuario();
        $id_video = $historico->getIdVideo();
        $progresso = $historico->getProgresso();


        // Verifica se o vídeo já está no histórico
        $registroExistente = $this->buscarPorUsuarioEVideo(
            $id_usuario,
            $id_video
        );


        // Se já existe, atualiza a data da visualização
        if ($registroExistente) {

            $sql = "UPDATE historico
                    SET data_visualizacao = CURRENT_TIMESTAMP,
                        progresso = ?
                    WHERE id_usuario = ?
                    AND id_video = ?";

            $stmt = $this->conexao->prepare($sql);

            $stmt->bind_param(
                "iii",
                $progresso,
                $id_usuario,
                $id_video
            );

            return $stmt->execute();
        }


        // Se ainda não existe, cria o registro
        $sql = "INSERT INTO historico
                (
                    id_usuario,
                    id_video,
                    progresso
                )
                VALUES (?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "iii",
            $id_usuario,
            $id_video,
            $progresso
        );

        return $stmt->execute();
    }


    // Lista o histórico do usuário
    public function listarPorUsuario($id_usuario)
    {
        $sql = "SELECT
                    historico.id_historico,
                    historico.id_usuario,
                    historico.id_video,
                    historico.progresso,
                    historico.data_visualizacao,
                    video.titulo,
                    video.descricao,
                    video.url_video,
                    video.caminho_arquivo,
                    video.id_categoria,
                    video.id_tipo_conteudo
                FROM historico
                INNER JOIN video
                    ON historico.id_video = video.id_video
                WHERE historico.id_usuario = ?
                ORDER BY historico.data_visualizacao DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_usuario
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        $historico = [];

        while ($dados = $resultado->fetch_assoc()) {
            $historico[] = $dados;
        }

        return $historico;
    }


    // Remove um vídeo específico do histórico
    public function remover($id_usuario, $id_video)
    {
        $sql = "DELETE FROM historico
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


    // Limpa todo o histórico do usuário
    public function limpar($id_usuario)
    {
        $sql = "DELETE FROM historico
                WHERE id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_usuario
        );

        return $stmt->execute();
    }
}