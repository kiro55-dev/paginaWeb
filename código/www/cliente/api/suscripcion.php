<?php
header('Content-Type: application/json');

$datos = [
    [
        "id_Pago_Pendiente" => 1,
        "Nombre_arte" => "Taekwondo",
        "Nombre_alumno" => "Iván",
        "Apellidos" => "Rojo Moreno",
        "Precio" => 50
        

    ],
    [
        "id_Pago_Pendiente" => null,
        "Nombre_arte" => "Kickboxing",
        "Nombre_alumno" => "Iván",
        "Apellidos" => "Rojo Moreno",
        "Precio" => 50
    ],
    [
        "id_Pago_Pendiente" => 2,
        "Nombre_arte" => "Taekwondo",
        "Nombre_alumno" => "Juan",
        "Apellidos" => "López Pérez",
        "Precio" => 50
    ],
    [
        "id_Pago_Pendiente" => 3,
        "Nombre_arte" => "Kickboxing",
        "Nombre_alumno" => "Juan",
        "Apellidos" => "López Pérez",
        "Precio" => 50
    ],
];


echo json_encode([
    "datos" => $datos
]);