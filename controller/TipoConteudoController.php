<?php

require_once __DIR__ . "/../dao/TipoConteudoDAO.php";

class TipoConteudoController
{
    private $tipoConteudoDAO;

    public function __construct()
    {
        if (
            !isset($_SESSION["usuario_tipo"]) ||
            $_SESSION["usuario_tipo"] !== "administrador"
        ) {
            die("Acesso negado.");
        }

        $this->tipoConteudoDAO = new TipoConteudoDAO();
    }

    public function cadastrar($nome, $descricao)
    {
        $tipoConteudo = new TipoConteudo();

        $tipoConteudo->setNome($nome);
        $tipoConteudo->setDescricao($descricao);

        return $this->tipoConteudoDAO->cadastrar($tipoConteudo);
    }

    public function listar()
    {
        return $this->tipoConteudoDAO->listar();
    }

    public function buscarPorId($id_tipo_conteudo)
    {
        return $this->tipoConteudoDAO->buscarPorId($id_tipo_conteudo);
    }

    public function atualizar(
        $id_tipo_conteudo,
        $nome,
        $descricao
    ) {
        $tipoConteudo = new TipoConteudo();

        $tipoConteudo->setIdTipoConteudo($id_tipo_conteudo);
        $tipoConteudo->setNome($nome);
        $tipoConteudo->setDescricao($descricao);

        return $this->tipoConteudoDAO->atualizar($tipoConteudo);
    }

    public function excluir($id_tipo_conteudo)
    {
        return $this->tipoConteudoDAO->excluir(
            $id_tipo_conteudo
        );
    }
}

?>