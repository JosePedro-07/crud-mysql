<?php
include "../config/db.php";

$id = $_GET["id"];
$conn->query("DELETE FROM produtos WHERE id=$id");

header("Location: read.php");
?>
