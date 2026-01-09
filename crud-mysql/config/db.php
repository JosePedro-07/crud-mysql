<?php
$host = "localhost";
$user = "usuario";
$pass = "senha";
$db   = "crud_mysql";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados");
}
?>
