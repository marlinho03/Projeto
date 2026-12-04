<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Anotacao.php";

class AnotacaoDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }

    public function cadastrar(Anotacao $anotacao)
    {
        $sql = "INSERT INTO anotacao
                (id_usuario, id_video, titulo, conteudo, timestamp_video)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $id_usuario = $anotacao->getIdUsuario();
        $id_video = $anotacao->getIdVideo();
        $titulo = $anotacao->getTitulo();
        $conteudo = $anotacao->getConteudo();
        $timestamp_video = $anotacao->getTimestampVideo();

        $stmt->bind_param(
            "iissi",
            $id_usuario,
            $id_video,
            $titulo,
            $conteudo,
            $timestamp_video
        );

        return $stmt->execute();
    }

    public function listarPorUsuarioEVideo($id_usuario, $id_video)
    {
        $sql = "SELECT *
                FROM anotacao
                WHERE id_usuario = ?
                AND id_video = ?
                ORDER BY data_criacao DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id_usuario,
            $id_video
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        $anotacoes = [];

        while ($dados = $resultado->fetch_assoc()) {
            $anotacoes[] = $dados;
        }

        return $anotacoes;
    }

    public function buscarPorIdEUsuario($id_anotacao, $id_usuario)
    {
        $sql = "SELECT *
                FROM anotacao
                WHERE id_anotacao = ?
                AND id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id_anotacao,
            $id_usuario
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function atualizar(Anotacao $anotacao)
    {
        $sql = "UPDATE anotacao
                SET titulo = ?,
                    conteudo = ?
                WHERE id_anotacao = ?
                AND id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $titulo = $anotacao->getTitulo();
        $conteudo = $anotacao->getConteudo();
        $id_anotacao = $anotacao->getIdAnotacao();
        $id_usuario = $anotacao->getIdUsuario();

        $stmt->bind_param(
            "ssii",
            $titulo,
            $conteudo,
            $id_anotacao,
            $id_usuario
        );

        return $stmt->execute();
    }

    public function excluir($id_anotacao, $id_usuario)
    {
        $sql = "DELETE FROM anotacao
                WHERE id_anotacao = ?
                AND id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "ii",
            $id_anotacao,
            $id_usuario
        );

        return $stmt->execute();
    }
}