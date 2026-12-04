<?php

class Video
{
    private $id_video;
    private $id_categoria;
    private $id_tipo_conteudo;
    private $id_usuario;
    private $titulo;
    private $descricao;
    private $caminho_arquivo;
    private $url_video;
    private $duracao;
    private $visualizacoes;
    private $data_cadastro;
    private $ativo;

    public function getIdVideo()
    {
        return $this->id_video;
    }

    public function setIdVideo($id_video)
    {
        $this->id_video = $id_video;
    }

    public function getIdCategoria()
    {
        return $this->id_categoria;
    }

    public function setIdCategoria($id_categoria)
    {
        $this->id_categoria = $id_categoria;
    }

    public function getIdTipoConteudo()
    {
        return $this->id_tipo_conteudo;
    }

    public function setIdTipoConteudo($id_tipo_conteudo)
    {
        $this->id_tipo_conteudo = $id_tipo_conteudo;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getCaminhoArquivo()
    {
        return $this->caminho_arquivo;
    }

    public function setCaminhoArquivo($caminho_arquivo)
    {
        $this->caminho_arquivo = $caminho_arquivo;
    }

    public function getUrlVideo()
    {
        return $this->url_video;
    }

    public function setUrlVideo($url_video)
    {
        $this->url_video = $url_video;
    }

    public function getDuracao()
    {
        return $this->duracao;
    }

    public function setDuracao($duracao)
    {
        $this->duracao = $duracao;
    }

    public function getVisualizacoes()
    {
        return $this->visualizacoes;
    }

    public function setVisualizacoes($visualizacoes)
    {
        $this->visualizacoes = $visualizacoes;
    }

    public function getDataCadastro()
    {
        return $this->data_cadastro;
    }

    public function setDataCadastro($data_cadastro)
    {
        $this->data_cadastro = $data_cadastro;
    }

    public function getAtivo()
    {
        return $this->ativo;
    }

    public function setAtivo($ativo)
    {
        $this->ativo = $ativo;
    }
}

?>