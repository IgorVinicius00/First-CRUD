<?php

require 'ProdutoController.php';

// Cria o controller
$controller = new ProdutoController();

// ========================
// DELETE
// ========================
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {

    $id = $_GET['id'];

    $controller->excluir($id);

    echo "Produto excluído com sucesso!";
    echo "<br><br>";
    echo "<a href='../resource/view/index.php'>
            <button>⬅ Voltar para o início</button>
          </a>";
    exit;
}

// ========================
// UPDATE
// ========================
if (isset($_POST['id'])) {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    $controller->atualizar($id, $nome, $preco, $quantidade);

    echo "Produto atualizado com sucesso!";
    echo "<br><a href='../resource/view/listar.php'>Voltar</a>";
    exit;
}

// ========================
// CREATE
// ========================
$nome = $_POST['nome'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

$controller->salvar($nome, $preco, $quantidade);

echo "Produto cadastrado com sucesso!";

?>