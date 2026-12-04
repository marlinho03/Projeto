<?php

require_once __DIR__ . "/../dao/CategoriaDAO.php";

class CategoriaController
{
    private $categoriaDAO;

    public function __construct()
    {
        if (
            !isset($_SESSION["usuario_tipo"]) ||
            $_SESSION["usuario_tipo"] !== "administrador"
        ) {
            die("Acesso negado.");
        }

        $this->categoriaDAO = new CategoriaDAO();
    }

    public function cadastrar($nome, $descricao)
    {
        $categoria = new Categoria();

        $categoria->setNome($nome);
        $categoria->setDescricao($descricao);

        return $this->categoriaDAO->cadastrar($categoria);
    }

    public function listar()
    {
        return $this->categoriaDAO->listar();
    }

    public function buscarPorId($id_categoria)
    {
        return $this->categoriaDAO->buscarPorId($id_categoria);
    }

    public function atualizar($id_categoria, $nome, $descricao)
    {
        $categoria = new Categoria();

        $categoria->setIdCategoria($id_categoria);
        $categoria->setNome($nome);
        $categoria->setDescricao($descricao);

        return $this->categoriaDAO->atualizar($categoria);
    }

    public function excluir($id_categoria)
    {
        return $this->categoriaDAO->excluir($id_categoria);
    }
}

?>