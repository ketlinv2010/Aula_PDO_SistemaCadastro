<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Produto</title>
</head>
<body>
    <h1>Cadastar Produto</h1>  
    <form action="salvar.php" method="post">
        <label for="">Nome</label>
        <br>
        <input type="text" name="nome" required>

        <br><br>

        <label for="">Preço</label>
        <br>
        <input type="number" name="preco" required>

        <br><br>

        <label for="">Quantidade</label>
        <br>
        <input type="number" name="quantidade">

        <button type="submit">Cadastrar</button>
    </form>
    <br>
    <a href="index.php">Página de Listagem</a>
</body>
</html>