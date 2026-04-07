<?php
include("config/db.php");

$tipo = $_POST['tipo'];
$desc = $_POST['desc'];
$tempo = $_POST['tempo'];

$conn->query("INSERT INTO eventos (tipo,descricao,tempo)
VALUES ('$tipo','$desc','$tempo')");
?>