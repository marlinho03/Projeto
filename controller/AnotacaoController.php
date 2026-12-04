<?php

require_once __DIR__ . "/../model/Anotacao.php";
require_once __DIR__ . "/../dao/AnotacaoDAO.php";

class AnotacaoController
{
    private $anotacaoDAO;

    public function __construct()
    {
        $this->anotacaoDAO = new AnotacaoDAO();
    }

    public function cadastrar($id_usuario, $id_video, $titulo, $conteudo, $timestamp_video)
    {
        $anotacao = new Anotacao();

        $anotacao->setIdUsuario($id_usuario);
        $anotacao->setIdVideo($id_video);
        $anotacao->setTitulo($titulo);
        $anotacao->setConteudo($conteudo);
        $anotacao->setTimestampVideo(
            $timestamp_video
        );

        return $this->anotacaoDAO->cadastrar($anotacao);
    }

    public function listarPorUsuarioEVideo($id_usuario, $id_video)
    {
        return $this->anotacaoDAO->listarPorUsuarioEVideo(
            $id_usuario,
            $id_video
        );
    }

    public function buscarPorIdEUsuario($id_anotacao, $id_usuario)
    {
        return $this->anotacaoDAO->buscarPorIdEUsuario(
            $id_anotacao,
            $id_usuario
        );
    }

    public function atualizar(
        $id_anotacao,
        $id_usuario,
        $titulo,
        $conteudo
    ) {
        $anotacao = new Anotacao();

        $anotacao->setIdAnotacao($id_anotacao);
        $anotacao->setIdUsuario($id_usuario);
        $anotacao->setTitulo($titulo);
        $anotacao->setConteudo($conteudo);

        return $this->anotacaoDAO->atualizar($anotacao);
    }

    public function excluir($id_anotacao, $id_usuario)
    {
        return $this->anotacaoDAO->excluir(
            $id_anotacao,
            $id_usuario
        );
    }
}
