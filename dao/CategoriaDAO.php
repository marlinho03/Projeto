<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Categoria.php";

class CategoriaDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }

    public function cadastrar(Categoria $categoria)
    {
        $sql = "INSERT INTO categoria (nome, descricao)
                VALUES (?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $nome = $categoria->getNome();
        $descricao = $categoria->getDescricao();

        $stmt->bind_param(
            "ss",
            $nome,
            $descricao
        );

        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "SELECT * FROM categoria";

        $resultado = $this->conexao->query($sql);

        $categorias = [];

        while ($dados = $resultado->fetch_assoc()) {
            $categorias[] = $dados;
        }

        return $categorias;
    }

    public function buscarPorId($id_categoria)
    {
        $sql = "SELECT * FROM categoria WHERE id_categoria = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_categoria);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function atualizar(Categoria $categoria)
    {
        $sql = "UPDATE categoria
                SET nome = ?, descricao = ?
                WHERE id_categoria = ?";

        $stmt = $this->conexao->prepare($sql);

        $nome = $categoria->getNome();
        $descricao = $categoria->getDescricao();
        $id_categoria = $categoria->getIdCategoria();

        $stmt->bind_param(
            "ssi",
            $nome,
            $descricao,
            $id_categoria
        );

        return $stmt->execute();
    }

    public function excluir($id_categoria)
    {
        $sql = "DELETE FROM categoria WHERE id_categoria = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_categoria);

        return $stmt->execute();
    }
}

?>