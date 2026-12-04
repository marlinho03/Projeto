<?php

require_once __DIR__ . "/../dao/UsuarioDAO.php";

class UsuarioController
{
    private $usuarioDAO;

    public function __construct()
    {
        $this->usuarioDAO = new UsuarioDAO();
    }

    public function cadastrar($nome, $email, $senha, $tipo_conta)
    {
        $usuario = new Usuario();

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $usuario->setNome($nome);
        $usuario->setEmail($email);
        $usuario->setSenha($senhaHash);
        $usuario->setTipoConta($tipo_conta);

        return $this->usuarioDAO->cadastrar($usuario);
    }

    public function login($email, $senha)
    {
        $usuario = $this->usuarioDAO->buscarPorEmail($email);

        if (!$usuario) {
            return false;
        }

        if (!password_verify($senha, $usuario['senha'])) {
            return false;
        }

        return $usuario;
    }

    public function listar()
    {
        return $this->usuarioDAO->listar();
    }

    public function buscarPorId($id_usuario)
    {
        return $this->usuarioDAO->buscarPorId($id_usuario);
    }

    public function buscarPorEmail($email)
    {
        return $this->usuarioDAO->buscarPorEmail($email);
    }

    public function atualizar($id_usuario, $nome, $email, $senha, $tipo_conta, $ativo)
    {
        
        $usuarioAtual = $this->usuarioDAO->buscarPorId($id_usuario);

        $usuario = new Usuario();

        $usuario->setIdUsuario($id_usuario);
        $usuario->setNome($nome);
        $usuario->setEmail($email);
        if (!empty($senha)) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $usuario->setSenha($senhaHash);
        } else {
            $usuario->setSenha($usuarioAtual['senha']);
        }
        $usuario->setTipoConta($tipo_conta);
        $usuario->setAtivo($ativo);

        return $this->usuarioDAO->atualizar($usuario);
    }
    
    public function excluir($id_usuario)
    {
         return $this->usuarioDAO->excluir($id_usuario);
    }
}

?>