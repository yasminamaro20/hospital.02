<?php
$conn = new mysqli("localhost","root","","rcp_scribe");
if($conn->connect_error){
    die("Erro");
}
?>