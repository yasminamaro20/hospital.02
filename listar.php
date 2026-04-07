<?php
include("config/db.php");

$res = $conn->query("SELECT * FROM eventos ORDER BY id DESC");

while($r = $res->fetch_assoc()){
    echo "<li>{$r['tempo']} - {$r['descricao']}</li>";
}
?>