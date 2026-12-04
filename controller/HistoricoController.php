<?php

require_once __DIR__ . "/../model/Historico.php";
require_once __DIR__ . "/../dao/HistoricoDAO.php";

class HistoricoController
{
    private $historicoDAO;

    public function __construct()
    {
        $this->historicoDAO = new HistoricoDAO();
    }


    // Registra ou atualiza uma visualização
    public function registrar($id_usuario, $id_video, $progresso = 0)
    {
        $historico = new Historico();

        $historico->setIdUsuario($id_usuario);
        $historico->setIdVideo($id_video);
        $historico->setProgresso($progresso);

        return $this->historicoDAO->registrar($historico);
    }


    // Verifica se um vídeo já existe no histórico do usuário
    public function buscarPorUsuarioEVideo($id_usuario, $id_video)
    {
        return $this->historicoDAO->buscarPorUsuarioEVideo(
            $id_usuario,
            $id_video
        );
    }


    // Retorna o histórico do usuário
    public function listarPorUsuario($id_usuario)
    {
        return $this->historicoDAO->listarPorUsuario(
            $id_usuario
        );
    }


    // Remove um vídeo específico do histórico
    public function remover($id_usuario, $id_video)
    {
        return $this->historicoDAO->remover(
            $id_usuario,
            $id_video
        );
    }


    // Limpa todo o histórico do usuário
    public function limpar($id_usuario)
    {
        return $this->historicoDAO->limpar(
            $id_usuario
        );
    }
}