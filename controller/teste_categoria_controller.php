<?php

require_once "CategoriaController.php";

$categoriaController = new CategoriaController();

echo "<h2>Teste do CategoriaController</h2>";

echo "<h3>Cadastro</h3>";

$resultado = $categoriaController->cadastrar(
    "Ação",
    "Filmes, séries e jogos de ação."
);

if ($resultado) {
    echo "Categoria cadastrada com sucesso!<br>";
} else {
    echo "Erro ao cadastrar categoria.<br>";
}


echo "<h3>Listagem</h3>";

$categorias = $categoriaController->listar();

foreach ($categorias as $categoria) {

    echo "ID: " . $categoria["id_categoria"] . "<br>";
    echo "Nome: " . $categoria["nome"] . "<br>";
    echo "Descrição: " . $categoria["descricao"] . "<br>";
    echo "<hr>";

}


echo "<h3>Busca por ID</h3>";

$id = $categorias[0]["id_categoria"];

$categoria = $categoriaController->buscarPorId($id);

echo "Categoria encontrada: " . $categoria["nome"] . "<br>";


echo "<h3>Atualização</h3>";

$resultado = $categoriaController->atualizar(
    $id,
    "Ação e Aventura",
    "Filmes, séries e jogos de ação e aventura."
);

if ($resultado) {
    echo "Categoria atualizada com sucesso!<br>";
} else {
    echo "Erro ao atualizar categoria.<br>";
}


echo "<h3>Exclusão</h3>";

$resultado = $categoriaController->excluir($id);

if ($resultado) {
    echo "Categoria excluída com sucesso!<br>";
} else {
    echo "Erro ao excluir categoria.<br>";
}

?>