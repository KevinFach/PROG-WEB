<?php
// Generar número aleatorio de alumnos entre 1 y 15
$num_alumnos = rand(1, 15);

// Arreglo para almacenar calificaciones
$calificaciones = [];

// Generar calificaciones aleatorias entre 70 y 100
for ($i = 1; $i <= $num_alumnos; $i++) {
    $calificacion = rand(50, 100); 
    if ($calificacion < 70) {
        $calificacion = 0; // Calificaciones menores a 70 se consideran 0
    }
    $calificaciones["Alumno $i"] = $calificacion;
}

// Mostrar las calificaciones
echo "<h3>Calificaciones del grupo:</h3>";
foreach ($calificaciones as $alumno => $nota) {
    echo "$alumno --> $nota<br>";
}

// Calcular promedio general
$suma = array_sum($calificaciones);
$promedio = $suma / count($calificaciones);

echo "<br><strong>Promedio general del grupo:</strong> " . number_format($promedio, 2) . "<br>";

// Determinar si el grupo aprobó o no
if ($promedio >= 70) {
    echo "<strong>Resultado del grupo:</strong> Aprobado <br><br>";
} else {
    echo "<strong>Resultado del grupo:</strong> Reprobado <br><br>";
}

// Mostrar alumnos aprobados (nota >= 70)
echo "<h3>Alumnos que aprobaron:</h3>";
$aprobados = array_filter($calificaciones, function($nota) {
    return $nota >= 70;
});

if (count($aprobados) > 0) {
    foreach ($aprobados as $alumno => $nota) {
        echo "$alumno --> $nota<br>";
    }
} else {
    echo "Ningún alumno aprobó ";
}
?>
