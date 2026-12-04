<?php

require_once __DIR__ . "/../../config/admin.php";

require_once "../../controller/CategoriaController.php";

$categoriaController = new CategoriaController();

$id_categoria = $_GET["id"];

if ($categoriaController->excluir($id_categoria)) {

    header("Location: listar.php");
    exit;

} else {

    echo "Erro ao excluir categoria.";

}

?>