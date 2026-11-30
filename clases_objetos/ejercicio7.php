<?php
    class Videojuego {
        public string $titulo;
        public string $plataforma;
        public int $anio;
    }

    $v1 = new Videojuego();
    $v1->titulo = "Minecraft";
    $v1->plataforma = "PC";
    $v1->anio = 2011;

    echo $v1->titulo . "<br>";
    echo $v1->plataforma . "<br>";
    echo $v1->anio . "<br>";

    $v2 = new Videojuego();
    $v2->titulo = "Spider-Man Remastered";
    $v2->plataforma = "PS5";
    $v2->anio = 2020;

    echo "<br>";
    echo $v2->titulo . "<br>";
    echo $v2->plataforma . "<br>";
    echo $v2->anio . "<br>";
?>