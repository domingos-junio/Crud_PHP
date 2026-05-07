<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "crud_php";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>