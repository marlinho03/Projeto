<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Video.php";

class VideoDAO
{
    private $conexao;

    public function __construct()
    {
        $database = new Database();
        $this->conexao = $database->conectar();
    }

    public function cadastrar(Video $video)
    {
        $sql = "INSERT INTO video
                (id_categoria, id_tipo_conteudo, id_usuario, titulo, descricao, caminho_arquivo, url_video, duracao)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $id_categoria = $video->getIdCategoria();
        $id_tipo_conteudo = $video->getIdTipoConteudo();
        $id_usuario = $video->getIdUsuario();
        $titulo = $video->getTitulo();
        $descricao = $video->getDescricao();
        $caminho_arquivo = $video->getCaminhoArquivo();
        $url_video = $video->getUrlVideo();
        $duracao = $video->getDuracao();

        $stmt->bind_param(
            "iiissssi",
            $id_categoria,
            $id_tipo_conteudo,
            $id_usuario,
            $titulo,
            $descricao,
            $caminho_arquivo,
            $url_video,
            $duracao
        );

        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "SELECT * FROM video ORDER BY id_video DESC";

        $resultado = $this->conexao->query($sql);

        $videos = [];

        while ($dados = $resultado->fetch_assoc()) {
            $videos[] = $dados;
        }

        return $videos;
    }

    public function listarPorCategoria($id_categoria)
    {
        $sql = "SELECT *
                FROM video
                WHERE id_categoria = ?
                ORDER BY id_video DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "i",
            $id_categoria
        );

        $stmt->execute();

        $resultado = $stmt->get_result();

        $videos = [];

        while ($dados = $resultado->fetch_assoc()) {
            $videos[] = $dados;
        }

        return $videos;
    }

    public function buscarPorId($id_video)
    {
        $sql = "SELECT * FROM video WHERE id_video = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_video);

        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function atualizar(Video $video)
    {
        $sql = "UPDATE video SET
                id_categoria = ?,
                id_tipo_conteudo = ?,
                id_usuario = ?,
                titulo = ?,
                descricao = ?,
                caminho_arquivo = ?,
                url_video = ?,
                duracao = ?
                WHERE id_video = ?";

        $stmt = $this->conexao->prepare($sql);

        $id_categoria = $video->getIdCategoria();
        $id_tipo_conteudo = $video->getIdTipoConteudo();
        $id_usuario = $video->getIdUsuario();
        $titulo = $video->getTitulo();
        $descricao = $video->getDescricao();
        $caminho_arquivo = $video->getCaminhoArquivo();
        $url_video = $video->getUrlVideo();
        $duracao = $video->getDuracao();
        $id_video = $video->getIdVideo();

        $stmt->bind_param(
            "iiissssii",
            $id_categoria,
            $id_tipo_conteudo,
            $id_usuario,
            $titulo,
            $descricao,
            $caminho_arquivo,
            $url_video,
            $duracao,
            $id_video
        );

        return $stmt->execute();
    }

    public function excluir($id_video)
    {
        $sql = "DELETE FROM video WHERE id_video = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param("i", $id_video);

        return $stmt->execute();
    }

    public function listarComFiltros(
        $id_categoria,
        $id_tipo_conteudo,
        $pesquisa = ""
    ) {
        $sql = "SELECT * FROM video WHERE 1 = 1";

        $tipos = "";
        $parametros = [];

        // Filtro por categoria
        if ($id_categoria > 0) {
            $sql .= " AND id_categoria = ?";
            $tipos .= "i";
            $parametros[] = $id_categoria;
        }

        // Filtro por tipo de conteúdo
        if ($id_tipo_conteudo > 0) {
            $sql .= " AND id_tipo_conteudo = ?";
            $tipos .= "i";
            $parametros[] = $id_tipo_conteudo;
        }

        // Pesquisa pelo título
        if (!empty($pesquisa)) {
            $sql .= " AND titulo LIKE ?";
            $tipos .= "s";
            $parametros[] = "%" . $pesquisa . "%";
        }

        $sql .= " ORDER BY id_video DESC";

        $stmt = $this->conexao->prepare($sql);

        if (!empty($parametros)) {
            $stmt->bind_param(
                $tipos,
                ...$parametros
            );
        }

        $stmt->execute();

        $resultado = $stmt->get_result();

        $videos = [];

        while ($dados = $resultado->fetch_assoc()) {
            $videos[] = $dados;
        }

        return $videos;
    }

    public function listarRelacionados(
        $id_video,
        $id_categoria,
        $id_tipo_conteudo,
        $limite = 3
    ) {

        $sql = "SELECT *

                FROM video

                WHERE id_video <> ?
                AND ativo = 1
                AND id_categoria = ?
                AND id_tipo_conteudo = ?

                ORDER BY visualizacoes DESC

                LIMIT ?";

        $stmt =
            $this->conexao->prepare(
                $sql
            );

        $stmt->bind_param(
            "iiii",
            $id_video,
            $id_categoria,
            $id_tipo_conteudo,
            $limite
        );

        $stmt->execute();

        $resultado =
            $stmt->get_result();

        $videos = [];

        while (
            $dados =
                $resultado->fetch_assoc()
        ) {

            $videos[] = $dados;
        }

        return $videos;
    }
}

?>