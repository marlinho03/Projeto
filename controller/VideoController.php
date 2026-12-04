<?php

require_once __DIR__ . "/../dao/VideoDAO.php";
require_once __DIR__ . "/../dao/CategoriaDAO.php";
require_once __DIR__ . "/../dao/TipoConteudoDAO.php";
require_once __DIR__ . "/../dao/UsuarioDAO.php";

class VideoController
{
    private $videoDAO;

    public function __construct()
    {
        $this->videoDAO = new VideoDAO();
    }

    public function cadastrar(
        $id_categoria,
        $id_tipo_conteudo,
        $id_usuario,
        $titulo,
        $descricao,
        $caminho_arquivo,
        $url_video,
        $duracao
    ) {
        $video = new Video();

        $video->setIdCategoria($id_categoria);
        $video->setIdTipoConteudo($id_tipo_conteudo);
        $video->setIdUsuario($id_usuario);
        $video->setTitulo($titulo);
        $video->setDescricao($descricao);
        $video->setCaminhoArquivo($caminho_arquivo);
        $video->setUrlVideo($url_video);
        $video->setDuracao($duracao);

        return $this->videoDAO->cadastrar($video);
    }

    public function listar()
    {
        return $this->videoDAO->listar();
    }

    public function buscarPorId($id_video)
    {
        return $this->videoDAO->buscarPorId($id_video);
    }

    public function atualizar(
        $id_video,
        $id_categoria,
        $id_tipo_conteudo,
        $id_usuario,
        $titulo,
        $descricao,
        $caminho_arquivo,
        $url_video,
        $duracao
    ) {
        $video = new Video();

        $video->setIdVideo($id_video);
        $video->setIdCategoria($id_categoria);
        $video->setIdTipoConteudo($id_tipo_conteudo);
        $video->setIdUsuario($id_usuario);
        $video->setTitulo($titulo);
        $video->setDescricao($descricao);
        $video->setCaminhoArquivo($caminho_arquivo);
        $video->setUrlVideo($url_video);
        $video->setDuracao($duracao);

        return $this->videoDAO->atualizar($video);
    }

    public function excluir($id_video)
    {
        return $this->videoDAO->excluir($id_video);
    }

    public function listarCategorias()
    {
        $categoriaDAO = new CategoriaDAO();

        return $categoriaDAO->listar();
    }

    public function listarTiposConteudo()
    {
        $tipoConteudoDAO = new TipoConteudoDAO();

        return $tipoConteudoDAO->listar();
    }

    public function listarUsuarios()
    {
        $usuarioDAO = new UsuarioDAO();

        return $usuarioDAO->listar();
    }

    public function listarPorCategoria($id_categoria)
    {
        return $this->videoDAO->listarPorCategoria(
            $id_categoria
        );
    }

    public function listarComFiltros(
        $id_categoria,
        $id_tipo_conteudo,
        $pesquisa = ""
    ) {
        return $this->videoDAO->listarComFiltros(
            $id_categoria,
            $id_tipo_conteudo,
            $pesquisa
        );
    }

    public function listarRelacionados(
        $id_video,
        $id_categoria,
        $id_tipo_conteudo,
        $limite = 3
    ) {

        return $this->videoDAO
            ->listarRelacionados(
                $id_video,
                $id_categoria,
                $id_tipo_conteudo,
                $limite
            );
    }

}

?>