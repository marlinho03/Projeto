<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/TipoConteudo.php";

class TipoConteudoDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }

    public function cadastrar(TipoConteudo $tipoConteudo)
    {
        $sql = "INSERT INTO tipo_conteudo (nome, descricao)
                VALUES (?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $nome = $tipoConteudo->getNome();
        $descricao = $tipoConteudo->getDescricao();

        $stmt->bind_param(
            "ss",
            $nome,
            $descricao
        );

        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "SELECT * FROM tipo_conteudo";

        $resultado = $this->conexao->query($sql);

        $tipos = [];

        while ($dados = $resultado->fetch_assoc()) {
            $tipos[] = $dados;
        }

        return $tipos;
    }

    public function buscarPorId($id_tipo_conteudo)
    {
        $sql = "SELECT * FROM tipo_conteudo
                WHERE id_tipo_conteudo = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_tipo_conteudo
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function atualizar(TipoConteudo $tipoConteudo)
    {
        $sql = "UPDATE tipo_conteudo
                SET nome = ?, descricao = ?
                WHERE id_tipo_conteudo = ?";

        $stmt = $this->conexao->prepare($sql);

        $nome = $tipoConteudo->getNome();
        $descricao = $tipoConteudo->getDescricao();
        $id_tipo_conteudo = $tipoConteudo->getIdTipoConteudo();

        $stmt->bind_param(
            "ssi",
            $nome,
            $descricao,
            $id_tipo_conteudo
        );

        return $stmt->execute();
    }

    public function excluir($id_tipo_conteudo)
    {
        $sql = "DELETE FROM tipo_conteudo
                WHERE id_tipo_conteudo = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_tipo_conteudo
        );

        return $stmt->execute();
    }
}

?>