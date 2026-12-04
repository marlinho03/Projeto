<?php

require_once "UsuarioController.php";

$usuarioController = new UsuarioController();

if ($usuarioController->excluir(11)) {
    echo "USUÁRIO EXCLUÍDO PELO CONTROLLER COM SUCESSO!";
} else {
    echo "ERRO AO EXCLUIR USUÁRIO!";
}

?>