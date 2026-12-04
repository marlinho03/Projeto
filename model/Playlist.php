<?php

class Playlist
{
    private $id_playlist;

    private $id_usuario;

    private $nome;

    private $descricao;

    private $data_criacao;


    public function getIdPlaylist()
    {
        return $this->id_playlist;
    }

    public function setIdPlaylist($id_playlist)
    {
        $this->id_playlist = $id_playlist;
    }


    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }


    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }


    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }


    public function getDataCriacao()
    {
        return $this->data_criacao;
    }

    public function setDataCriacao($data_criacao)
    {
        $this->data_criacao = $data_criacao;
    }
}