<?php

class TipoConteudo
{
    private $id_tipo_conteudo;
    private $nome;
    private $descricao;

    public function getIdTipoConteudo()
    {
        return $this->id_tipo_conteudo;
    }

    public function setIdTipoConteudo($id_tipo_conteudo)
    {
        $this->id_tipo_conteudo = $id_tipo_conteudo;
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
}

?>