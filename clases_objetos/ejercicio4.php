<?php
    class Corte {
        public string $estilo;
        public int $precio;
        public int $minutos;
    }

    $corte1 = new Corte();
    $corte1->estilo = "Taper Fade";
    $corte1->precio = 20000;
    $corte1->minutos = 35;

    echo $corte1->estilo . "<br>";
    echo $corte1->precio . "<br>";
    echo $corte1->minutos . "<br>";

    $corte2 = new Corte();
    $corte2->estilo = "Buzz Cut";
    $corte2->precio = 15000;
    $corte2->minutos = 20;

    echo "<br>";
    echo $corte2->estilo . "<br>";
    echo $corte2->precio . "<br>";
    echo $corte2->minutos . "<br>";
?>