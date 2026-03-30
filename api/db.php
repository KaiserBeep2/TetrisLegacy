<?php
$conn = new mysqli("localhost", "root", "", "score");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>