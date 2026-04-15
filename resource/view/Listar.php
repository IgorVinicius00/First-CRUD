<?php

require '../../controller/ProdutoController.php';

// cria o controller
$controller = new ProdutoController();

// chama a função listar
$produtos = $controller->listar();

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
</head>
<body>

<h2>📋 Produtos cadastrados</h2>

<?php foreach ($produtos as $produto): ?>

    <p>
        Nome: <?= $produto['nome'] ?> <br>
        Preço: R$ <?= $produto['preco'] ?> <br>
        Quantidade: <?= $produto['quantidade'] ?>

        <a href="../../controller/Route.php?acao=excluir&id=<?= $produto['id'] ?>"> ❌ Excluir </a>
        <a href="editar.php?id=<?= $produto['id'] ?>"> ✏️ Editar</a>
    </p>

    <hr>

<?php endforeach; ?>

<br>
<a href="index.php">⬅ Voltar</a>

</body>
</html>