<?php
// ../api/inscribirse
$data = json_decode(file_get_contents('php://input'), true);

$idEvento = $data['id_evento'];
$idAlumno = $data['id_alumno'];

// ... tu lógica de base de datos ...