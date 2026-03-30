<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

echo "<pre>";
echo "</pre>";

$nombre = $_POST['nombre'] ?? null;
$puntos = $_POST['score'] ?? null;

if(!$nombre || !$puntos){
    echo "❌ NO llegaron datos";
    exit;
}

$conn->query("INSERT INTO scores (Nombre, Puntos) VALUES ('$nombre', $puntos)");

echo "✅ Guardado correctamente";