<?php
include "../config/db.php";
$result = $conn->query("SELECT * FROM produtos");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Produtos</title>
</head>
<body>
<h2>Produtos</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Descrição</th>
    <th>Preço</th>
    <th>Ações</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["nome"] ?></td>
    <td><?= $row["descricao"] ?></td>
    <td><?= $row["preco"] ?></td>
    <td>
        <a href="update.php?id=<?= $row["id"] ?>">Editar</a> |
        <a href="delete.php?id=<?= $row["id"] ?>">Excluir</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="../index.php">Voltar</a>
</body>
</html>
