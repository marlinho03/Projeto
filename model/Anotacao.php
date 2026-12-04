<?php

class Anotacao
{
    private $id_anotacao;
    private $id_usuario;
    private $id_video;
    private $titulo;
    private $conteudo;
    private $data_criacao;


    public function getIdAnotacao()
    {
        return $this->id_anotacao;
    }

    public function setIdAnotacao($id_anotacao)
    {
        $this->id_anotacao = $id_anotacao;
    }


    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }


    public function getIdVideo()
    {
        return $this->id_video;
    }

    public function setIdVideo($id_video)
    {
        $this->id_video = $id_video;
    }


    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }


    public function getConteudo()
    {
        return $this->conteudo;
    }

    public function setConteudo($conteudo)
    {
        $this->conteudo = $conteudo;
    }


    public function getDataCriacao()
    {
        return $this->data_criacao;
    }

    public function setDataCriacao($data_criacao)
    {
        $this->data_criacao = $data_criacao;
    }

    private $timestamp_video;

    public function getTimestampVideo()
    {
        return $this->timestamp_video;
    }

    public function setTimestampVideo($timestamp_video)
    {
        $this->timestamp_video = $timestamp_video;
    }
}
