<?php
    namespace ejercicio1;

    class caballos{
       

        public string $nombre;
        public string $propietario;
        public string $montador;
        public string $andar;
        public int $edad;
       
    }

    $diamante = new caballos();

 
    $diamante->nombre = "Diamante Caótico de Salem";
    $diamante->propietario = "Agropecuaria Nobleza Equina";
    $diamante->montador = "Diego Chara Andrade";
    $diamante->andar = "P3: Trocha Colombiana";
    $diamante->edad =7;


    
    echo $diamante->nombre . "<br>";
    echo $diamante->propietario . "<br>";
    echo $diamante->montador . "<br>";
    echo $diamante->andar . "<br>";
    echo $diamante->edad . "<br>";

    $mixtura = new caballos();
    $mixtura->nombre = "Mixtura de la Betulia FC";
    $mixtura->propietario = "Criadero La Cristalina";
    $mixtura->montador = "Fabián Camilo Cossío";
    $mixtura->andar = "P3: Trocha Colombiana";
    $mixtura->edad = 12;

    echo "<br>";
    echo $mixtura->nombre . "<br>";
    echo $mixtura->propietario . "<br>";
    echo $mixtura->montador . "<br>";
    echo $mixtura->andar . "<br>";
    echo $mixtura->edad . "<br>";
?>