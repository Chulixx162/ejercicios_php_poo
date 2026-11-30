<?php
    namespace ejercicio1;

    class Moto{
       

        public string $nombre;
        public string $propietario;
        public string $tipo;
        public string $placa;
        public int $modelo;
       
    }

    $ninja = new Moto();

 
    $ninja->nombre = "Kawasaki Ninja H2R ABS";
    $ninja->propietario = "Juan Manuel Silva";
    $ninja->tipo = "Deportiva";
    $ninja->placa = "KAW 26H";
    $ninja->modelo = 2026;


    
    echo $ninja->nombre . "<br>";
    echo $ninja->propietario . "<br>";
    echo $ninja->tipo . "<br>";
    echo $ninja->placa . "<br>";
    echo $ninja->modelo . "<br>";

    $tx = new Moto();
    $tx->nombre = "XT 660 XC";
    $tx->propietario = "Rigoberto Coronado Tello";
    $tx->tipo = "enduro";
    $tx->placa = "YAM 09X";
    $tx->modelo = 2009;

    echo "<br>";
    echo $tx->nombre . "<br>";
    echo $tx->propietario . "<br>";
    echo $tx->tipo . "<br>";
    echo $tx->placa . "<br>";
    echo $tx->modelo . "<br>";
?>