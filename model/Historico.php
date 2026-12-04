<?php

class Historico
{
    private $id_historico;
    private $id_usuario;
    private $id_video;
    private $progresso;
    private $data_visualizacao;


    public function getIdHistorico()
    {
        return $this->id_historico;
    }

    public function setIdHistorico($id_historico)
    {
        $this->id_historico = $id_historico;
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


    public function getProgresso()
    {
        return $this->progresso;
    }

    public function setProgresso($progresso)
    {
        $this->progresso = $progresso;
    }


    public function getDataVisualizacao()
    {
        return $this->data_visualizacao;
    }

    public function setDataVisualizacao($data_visualizacao)
    {
        $this->data_visualizacao = $data_visualizacao;
    }
}