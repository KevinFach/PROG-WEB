<?php
    $a = 10;
    $b = 5;
    echo("Suma: " . ($a + $b)) . "<br>";
    echo("Resta: " . ($a - $b)) . "<br>";
    echo("División: " . ($a / $b)  ."<br>");
    echo("Multiplicación: " . ($a * $b) . "<br>");
    echo("Módulo: " . ($a % $b));

    echo("<br>");
    echo("=================================================" . "<br>");
    echo("<br>");
    echo("TABLAS DE MULTIPLICAR");
    echo("<br>");

    for ($i = 1; $i <= 10; $i++){

        echo("<br>");
        echo("Tabla del " . $i . ("<br>"));

        for ($j = 1; $j <= 10; $j++){

            $resultado = $i * $j;

            echo($i . "x" . $j . "=" . $resultado . "<br>");
        }
    }
    

?>