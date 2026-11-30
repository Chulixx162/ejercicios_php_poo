<?php
    class Celular {
        public string $marca;
        public string $modelo;
        public int $almacenamiento;
    }

    $cel1 = new Celular();
    $cel1->marca = "Apple";
    $cel1->modelo = "iPhone 13";
    $cel1->almacenamiento = 128;

    echo $cel1->marca . "<br>";
    echo $cel1->modelo . "<br>";
    echo $cel1->almacenamiento . "<br>";

    $cel2 = new Celular();
    $cel2->marca = "Samsung";
    $cel2->modelo = "Galaxy S23";
    $cel2->almacenamiento = 256;

    echo "<br>";
    echo $cel2->marca . "<br>";
    echo $cel2->modelo . "<br>";
    echo $cel2->almacenamiento . "<br>";
?>