<?php
include "../config/db.php";

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];

    $sql = "UPDATE produtos 
            SET nome='$nome', descricao='$descricao', preco='$preco'
            WHERE id=$id";

    $conn->query($sql);
    header("Location: read.php");
}

$result = $conn->query("SELECT * FROM produtos WHERE id=$id");
$produto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Produto</title>
</head>
<body>
<h2>Editar Produto</h2>

<form method="post">
    <input type="text" name="nome" value="<?= $produto["nome"] ?>" required><br><br>
    <input type="text" name="descricao" value="<?= $produto["descricao"] ?>"><br><br>
    <input type="number" step="0.01" name="preco" value="<?= $produto["preco"] ?>" required><br><br>
    <button type="submit">Atualizar</button>
</form>
</body>
</html>
