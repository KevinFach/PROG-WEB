<?php
function evaluarAlumno($notas) {
    // Calcular el promedio usando array_sum y count
    $promedio = array_sum($notas) / count($notas);
    
    // Determinar el estado del alumno
    if ($promedio >= 70) {
        $estado = "Aprobado";
    } else {
        $estado = "Reprobado";
    }

    // Crear el mensaje final
    $mensaje = "El alumno está $estado con un promedio de " . number_format($promedio, 2);

    // Retornar el mensaje en mayúsculas
    return strtoupper($mensaje);
}


$notasAlumno = [100, 100, 90, 100, 100];
echo evaluarAlumno($notasAlumno);
?>
