<?php

require_once "TipoConteudoController.php";

$tipoConteudoController = new TipoConteudoController();

echo "<h2>Teste do TipoConteudoController</h2>";

echo "<h3>Listagem</h3>";

$tipos = $tipoConteudoController->listar();

foreach ($tipos as $tipo) {

    echo "ID: " . $tipo["id_tipo_conteudo"] . "<br>";
    echo "Nome: " . $tipo["nome"] . "<br>";
    echo "Descrição: " . $tipo["descricao"] . "<br>";
    echo "<hr>";

}


echo "<h3>Busca por ID</h3>";

$id = $tipos[0]["id_tipo_conteudo"];

$tipo = $tipoConteudoController->buscarPorId($id);

echo "Tipo encontrado: " . $tipo["nome"] . "<br>";


echo "<h3>Cadastro</h3>";

$resultado = $tipoConteudoController->cadastrar(
    "Teste",
    "Tipo de conteúdo criado apenas para teste."
);

if ($resultado) {
    echo "Tipo de conteúdo cadastrado com sucesso!<br>";
} else {
    echo "Erro ao cadastrar tipo de conteúdo.<br>";
}


echo "<h3>Atualização</h3>";

$tiposAtualizados = $tipoConteudoController->listar();

$ultimoTipo = end($tiposAtualizados);

$idTeste = $ultimoTipo["id_tipo_conteudo"];

$resultado = $tipoConteudoController->atualizar(
    $idTeste,
    "Teste Atualizado",
    "Descrição do tipo de conteúdo atualizado."
);

if ($resultado) {
    echo "Tipo de conteúdo atualizado com sucesso!<br>";
} else {
    echo "Erro ao atualizar tipo de conteúdo.<br>";
}


echo "<h3>Exclusão</h3>";

$resultado = $tipoConteudoController->excluir($idTeste);

if ($resultado) {
    echo "Tipo de conteúdo excluído com sucesso!<br>";
} else {
    echo "Erro ao excluir tipo de conteúdo.<br>";
}

?>