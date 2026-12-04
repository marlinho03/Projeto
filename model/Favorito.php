<?php

class Favorito
{
    private $id_usuario;
    private $id_video;
    private $data_adicao;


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


    public function getDataAdicao()
    {
        return $this->data_adicao;
    }

    public function setDataAdicao($data_adicao)
    {
        $this->data_adicao = $data_adicao;
    }
}