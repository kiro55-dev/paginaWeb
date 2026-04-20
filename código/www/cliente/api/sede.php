<?php
header('Content-Type: application/json');

$sedes = [
    ["id" => 1, "nombre" => "Roquetas"],
    ["id" => 2, "nombre" => "Vicar"],
    ["id" => 3, "nombre" => "Almerimar"]
];

echo json_encode([
    "datos" => $sedes
]);