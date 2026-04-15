<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->
    <title>CRUD de Produtos</title> 
</head>
<body>

<h2>➕ Cadastrar novo produto</h2>

<!-- Formulário que envia dados para o PHP -->
<form action="../../controller/Route.php" method="POST">

     <label>Nome:</label>
    <input type="text" name="nome" placeholder="Nome do produto" required>
    <br><br>

     <label>Preço:</label>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required>
    <br><br>

     <label>Quantidade:</label>
    <input type="number" name="quantidade" placeholder="Quantidade" required>
    <br><br>

    <button type="submit">Cadastrar</button>
</form>

<br>
<hr>
<br>

<a href="Listar.php">📋 Ver produtos cadastrados</a>

</body>
</html>