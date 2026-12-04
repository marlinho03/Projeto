<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Usuario.php";

class UsuarioDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }

    public function cadastrar(Usuario $usuario)
    {
        $sql = "INSERT INTO usuario (nome, email, senha, tipo_conta)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $nome = $usuario->getNome();
        $email = $usuario->getEmail();
        $senha = $usuario->getSenha();
        $tipo_conta = $usuario->getTipoConta();

        $stmt->bind_param(
            "ssss",
            $nome,
            $email,
            $senha,
            $tipo_conta
        );

        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "SELECT * FROM usuario";

        $resultado = $this->conexao->query($sql);

        $usuarios = [];

        while ($dados = $resultado->fetch_assoc()) {
            $usuarios[] = $dados;
        }

        return $usuarios;
    }

    public function buscarporId($id_usuario)
    {
        $sql = "SELECT * FROM usuario WHERE id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_usuario);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuario WHERE email = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function atualizar(Usuario $usuario)
    {
        $sql = "UPDATE usuario
                SET nome = ?, email = ?, senha = ?, tipo_conta = ?, ativo = ?
                WHERE id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $nome = $usuario->getNome();
        $email = $usuario->getEmail();
        $senha = $usuario->getSenha();
        $tipo_conta = $usuario->getTipoConta();
        $ativo = $usuario->getAtivo();
        $id_usuario = $usuario->getIdUsuario();

        $stmt->bind_param(
            "ssssii",
            $nome,
            $email,
            $senha,
            $tipo_conta,
            $ativo,
            $id_usuario
        );

        return $stmt->execute();
    }

    public function excluir($id_usuario)
    {
        $sql = "DELETE FROM usuario WHERE id_usuario = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_usuario);

        return $stmt->execute();
    }
}
?>