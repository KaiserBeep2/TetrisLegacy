<?php
include 'db.php';

$result = $conn->query("SELECT Nombre, Puntos FROM scores ORDER BY Puntos DESC LIMIT 20");

$scores = [];

while($row = $result->fetch_assoc()){
    $scores[] = $row;
}

header('Content-Type: application/json');
echo json_encode($scores);