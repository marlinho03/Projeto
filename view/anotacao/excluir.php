<?php

require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../controller/AnotacaoController.php";

$controller = new AnotacaoController();

$id_usuario = $_SESSION["usuario_id"];

if (!isset($_POST["id"]) || empty($_POST["id"])) {
    header("Location: ../video/listar.php");
    exit;
}

$id_anotacao = (int) $_POST["id"];

// Primeiro verifica se a anotação pertence ao usuário logado
$anotacao = $controller->buscarPorIdEUsuario(
    $id_anotacao,
    $id_usuario
);

if (!$anotacao) {
    header("Location: ../video/listar.php");
    exit;
}

// Guarda o vídeo antes de excluir
$id_video = $anotacao["id_video"];

$resultado = $controller->excluir(
    $id_anotacao,
    $id_usuario
);

if ($resultado) {
    header("Location: ../video/visualizar.php?id=" . $id_video);
    exit;
}

header("Location: ../video/visualizar.php?id=" . $id_video);
exit;