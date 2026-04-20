<?php
header('Content-Type: application/json');

$eventos = [
    [
        "id" => 1, 
        "Titulo" => "Curso de arbitraje",
        "Fecha" => "2025-03-15",
        "Fecha_inscripcion" => "2025-03-10",
        "Edad_min" => 14,
        "Edad_max" => 18,
        "Descripcion" => "¡Perfecciona tus conocimientos y conviértete en árbitro certificado!
                        Participa en nuestro curso oficial de arbitraje, donde aprenderás las normas actualizadas, criterios de puntuación y práctica en combate.",
        "imagen" => "../imagenes/fotoEventos/arbitro1.jpg",
        "Lugar_celebracion" => "Benidorm"
    ],
    [
        "id" => 2, 
        "Titulo" => "Campeonato Taekwondo",
        "Fecha" => "2025-06-01",
        "Fecha_inscripcion" => "2025-03-10",
        "Edad_min" => 14,
        "Edad_max" => 18,
        "Descripcion" => "¡Prepárate para vivir la emoción y la adrenalina del Taekwondo en su máximo nivel! Invitamos a competidores de todas las edades y categorías
                         a participar en este campeonato, donde la disciplina, la técnica y el espíritu deportivo serán los protagonistas.",
        "imagen" => "../imagenes/fotoEventos/campeonato1.png",
        "Lugar_celebracion" => "Roquetas de Mar"
    ],
    [
        "id" => 3, 
        "Titulo" => "Examen de cinturon",
        "Fecha" => "2025-10-20",
                "Fecha_inscripcion" => "2025-03-10",
        "Edad_min" => 14,
        "Edad_max" => 18,
        "Descripcion" => "Anímate a subir de cinturón en este examen, llegarás al próximo nivel y estarás un paso más cerca del cinturón negro",
        "imagen" => "../imagenes/fotoEventos/examen1.jpg",
        "Lugar_celebracion" => "Roquetas de Mar"
    ]
];

echo json_encode([
    "datos" => $eventos
]);