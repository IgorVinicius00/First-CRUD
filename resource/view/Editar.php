<?php

require '../../controller/ProdutoController.php';

$controller = new ProdutoController();

$id = $_GET['id'];

$produto = $controller->buscarPorId($id);

// segurança básica
if (!$produto) {
    die("Produto não encontrado!");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar produto</title>
</head>
<body>

<h2>Editar ✏️ </h2>

<form action="../../controller/Route.php" method="POST">

    <!-- ID escondido -->
    <input type="hidden" name="id" value="<?= $produto['id'] ?>">

    <input type="text" name="nome" value="<?= $produto['nome'] ?>" required>
    <br><br>

    <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>
    <br><br>

    <input type="number" name="quantidade" value="<?= $produto['quantidade'] ?>" required>
    <br><br>

    <button type="submit">Atualizar</button>

</form>

<br>
<a href="listar.php">Voltar</a>

</body>
</html>