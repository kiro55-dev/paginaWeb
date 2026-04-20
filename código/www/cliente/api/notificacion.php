<?php
// api_simulada.php
header('Content-Type: application/json');

// Simulación de los datos
$notificaciones = [
    "Notificaciones" => 3
];



    echo json_encode(['datos' => $notificaciones]);
?>

