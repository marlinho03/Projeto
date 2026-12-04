<?php

require_once __DIR__ . "/../../config/admin.php";
require_once "../../controller/UsuarioController.php";

$usuarioController = new UsuarioController();

$id_usuario = $_GET["id"];

if ($usuarioController->excluir($id_usuario)) {

    header("Location: listar.php");
    exit;

} else {

    echo "Erro ao excluir usuário.";

}

?>