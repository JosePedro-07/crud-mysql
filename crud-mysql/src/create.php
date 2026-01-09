<?php
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];

    $sql = "INSERT INTO produtos (nome, descricao, preco)
            VALUES ('$nome', '$descricao', '$preco')";

    $conn->query($sql);
    header("Location: read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Produto</title>
</head>
<body>
<h2>Cadastrar Produto</h2>

<form method="post">
    <input type="text" name="nome" placeholder="Nome" required><br><br>
    <input type="text" name="descricao" placeholder="Descrição"><br><br>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required><br><br>
    <button type="submit">Salvar</button>
</form>
</body>
</html>
