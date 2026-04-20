<?php
// api_simulada.php
header('Content-Type: application/json');

$datos = [
    ["id"=>101,"Nombre"=>"Iván Montes Apellido2","Puntos"=>2500,"Tendencia"=>"up","Imagen"=>"../imagenes/fotoAlumnos/ivan.png","edad"=>18,"sexo"=>"M"],
    ["id"=>102,"Nombre"=>"Santiago Rodríguez Navarro","Puntos"=>2450,"Tendencia"=>"down","edad"=>17,"sexo"=>"M"],
    ["id"=>103,"Nombre"=>"Sofía Martínez Romero","Puntos"=>2300,"Tendencia"=>"neutral","edad"=>16,"sexo"=>"F"],
    ["id"=>104,"Nombre"=>"Carlos López Gil","Puntos"=>2300,"Tendencia"=>"up","edad"=>15,"sexo"=>"M"],
    ["id"=>105,"Nombre"=>"Matías González Pineda","Puntos"=>2150,"Tendencia"=>"down","edad"=>14,"sexo"=>"M"],
    ["id"=>106,"Nombre"=>"Lucía Hernández Varela","Puntos"=>2100,"Tendencia"=>"up","edad"=>13,"sexo"=>"F"],
    ["id"=>107,"Nombre"=>"Diego Pérez Almagro","Puntos"=>2050,"Tendencia"=>"down","edad"=>12,"sexo"=>"M"],
    ["id"=>108,"Nombre"=>"Isabella Sánchez Cordero","Puntos"=>1980,"Tendencia"=>"neutral","edad"=>11,"sexo"=>"F"],
    ["id"=>109,"Nombre"=>"Alejandro Ramírez Soler","Puntos"=>1950,"Tendencia"=>"up","edad"=>10,"sexo"=>"M"],
    ["id"=>110,"Nombre"=>"Gabriela Torres Vidal","Puntos"=>1900,"Tendencia"=>"down","edad"=>9,"sexo"=>"F"],
    ["id"=>111,"Nombre"=>"Daniel Flores Carrasco","Puntos"=>1820,"Tendencia"=>"down","edad"=>8,"sexo"=>"M"],
    ["id"=>112,"Nombre"=>"Fernanda Rivera Pastor","Puntos"=>1750,"Tendencia"=>"up","edad"=>7,"sexo"=>"F"],
    ["id"=>113,"Nombre"=>"Nicolás Gómez Serrano","Puntos"=>1700,"Tendencia"=>"neutral","edad"=>6,"sexo"=>"M"],
    ["id"=>114,"Nombre"=>"Elena Díaz Marín","Puntos"=>1650,"Tendencia"=>"up","edad"=>5,"sexo"=>"F"],
    ["id"=>115,"Nombre"=>"Javier Cruz Ferrer","Puntos"=>1650,"Tendencia"=>"down","edad"=>16,"sexo"=>"M"],
    ["id"=>116,"Nombre"=>"Mariana Reyes Lozano","Puntos"=>1600,"Tendencia"=>"neutral","edad"=>15,"sexo"=>"F"],
    ["id"=>117,"Nombre"=>"Luis Morales Cabrera","Puntos"=>1550,"Tendencia"=>"up","edad"=>14,"sexo"=>"M"],
    ["id"=>118,"Nombre"=>"Camila Ortiz Aguilar","Puntos"=>1500,"Tendencia"=>"down","edad"=>13,"sexo"=>"F"],
    ["id"=>119,"Nombre"=>"Andrés Gutiérrez Méndez","Puntos"=>1480,"Tendencia"=>"down","edad"=>12,"sexo"=>"M"],
    ["id"=>120,"Nombre"=>"Valeria Castro Ibáñez","Puntos"=>1420,"Tendencia"=>"up","edad"=>11,"sexo"=>"F"],
    ["id"=>121,"Nombre"=>"Sebastián Vargas Moya","Puntos"=>1350,"Tendencia"=>"neutral","edad"=>10,"sexo"=>"M"],
    ["id"=>122,"Nombre"=>"Paula Ramos Esteban","Puntos"=>1300,"Tendencia"=>"up","edad"=>9,"sexo"=>"F"],
    ["id"=>123,"Nombre"=>"Felipe Ruiz Gallego","Puntos"=>1250,"Tendencia"=>"down","edad"=>8,"sexo"=>"M"],
    ["id"=>124,"Nombre"=>"Martina Jiménez Sáez","Puntos"=>1200,"Tendencia"=>"neutral","edad"=>7,"sexo"=>"F"],
    ["id"=>125,"Nombre"=>"Samuel Mendoza León","Puntos"=>1150,"Tendencia"=>"up","edad"=>6,"sexo"=>"M"],
    ["id"=>126,"Nombre"=>"Victoria Silva Campos","Puntos"=>1100,"Tendencia"=>"down","edad"=>5,"sexo"=>"F"],
    ["id"=>127,"Nombre"=>"Emilio Castillo Vega","Puntos"=>1050,"Tendencia"=>"down","edad"=>17,"sexo"=>"M"],
    ["id"=>128,"Nombre"=>"Daniela Rojas Fuentes","Puntos"=>1000,"Tendencia"=>"neutral","edad"=>16,"sexo"=>"F"],
    ["id"=>129,"Nombre"=>"Julián Medina Soto","Puntos"=>950,"Tendencia"=>"up","edad"=>15,"sexo"=>"M"],
    ["id"=>130,"Nombre"=>"Abril Herrera Cano","Puntos"=>900,"Tendencia"=>"down","edad"=>14,"sexo"=>"F"]
];

echo json_encode(['datos' => $datos]);
