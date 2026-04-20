<?php

// CONSULTA SQL
// SELECT 
//     c.id_Cinturon,
//     c.Color, -- Aquí obtendrías el número o el string si lo cambiaste
//     t.id_Teoria,
//     t.Titulo as Titulo_Teoria,
//     co.url as Url_Contenido
// FROM Cinturon c
// LEFT JOIN Teoria t ON c.id_Cinturon = t.Cinturon_id
// LEFT JOIN Contenido co ON t.id_Teoria = co.Teoria_id
// ORDER BY c.id_Cinturon ASC;


// ../api/temario.php
header('Content-Type: application/json');

// Simulación de los datos
$cinturones = [
    [
        'id_Cinturon' => 1,
        'nombre' => 'Blanco',
        'Titulo' => 'Cinturón blanco',
        // Simulamos 1 o 2 contenidos por teoría
        'contenidos' => [
            ['url' => 'https://www.guao.org/sites/default/files/biblioteca/Taekwondo.pdf'], // PDF local
            ['url' => 'https://www.youtube.com/watch?v=eFtd8TS9Pt0'] // Enlace externo
        ]
    ],
    [
        'id_Cinturon' => 2,
        'nombre_color' => 'Blanco-Amarillo',
        'Titulo' => 'Cinturón blanco-amarillo',
        'contenidos' => [
            ['url' => 'https://www.youtube.com/watch?v=4vAdfbs0Rlo&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=9'] // Solo un PDF
        ]
    ],
    [
        'id_Cinturon' => 3,
        'nombre_color' => 'Amarillo',
        'Titulo' => 'Cinturón amarillo',
        'contenidos' => [
            ['url' => 'https://www.youtube.com/watch?v=4W9lza3V5R4&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=6'],
        ]
    ],
    [
        'id_Cinturon' => 4,
        'nombre_color' => 'Amarillo-Verde',
        'Titulo' => 'Cinturón amarillo-verde',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=xjLmmyvNWT8&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=5']]
    ],
    [
        'id_Cinturon' => 5,
        'nombre_color' => 'Verde',
        'Titulo' => 'Cinturón verde',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=ccOy9Z1hZVk&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=4']]
    ],
    [
        'id_Cinturon' => 6,
        'nombre_color' => 'Verde-Azul',
        'Titulo' => 'Cinturón verde-azul',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=Lc3aI94y1JM&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=1']]
    ],
    [
        'id_Cinturon' => 7,
        'nombre_color' => 'Azul',
        'Titulo' => 'Cinturón azul',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=Lc3aI94y1JM&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=7']]
    ],
    [
        'id_Cinturon' => 8,
        'nombre_color' => 'Azul-Rojo',
        'Titulo' => 'Cinturón azul-rojo',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=P_6i96pDZLw&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=2']]
    ],
    [
        'id_Cinturon' => 9,
        'nombre_color' => 'Rojo',
        'Titulo' => 'Cinturón rojo',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=m7UEsVD-hpg&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=3']]
    ],
    [
        'id_Cinturon' => 10,
        'nombre_color' => 'Rojo-Negro',
        'Titulo' => 'Cinturón rojo-negro',
        'contenidos' => [['url' => 'https://www.youtube.com/watch?v=L35mUDanJtc&list=PLrg-CWC7XuWJz433knUdyR-8YifO_7UnT&index=8']]
    ],
];



    echo json_encode(['datos' => $cinturones]);

