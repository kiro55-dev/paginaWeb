<?php
// api_simulada.php
header('Content-Type: application/json');

// Simulación de los datos
$cuenta = [
    "Correo" => "rojomorenoivan@gmail.com"
];



    echo json_encode(['datos' => $cuenta]);

