<?php
    class Anime {
        public string $titulo;
        public string $protagonista;
        public int $capitulos;
    }

    $a1 = new Anime();
    $a1->titulo = "Dragon Ball Z";
    $a1->protagonista = "Goku";
    $a1->capitulos = 291;

    echo $a1->titulo . "<br>";
    echo $a1->protagonista . "<br>";
    echo $a1->capitulos . "<br>";

    $a2 = new Anime();
    $a2->titulo = "Attack on Titan";
    $a2->protagonista = "Eren Yeager";
    $a2->capitulos = 89;

    echo "<br>";
    echo $a2->titulo . "<br>";
    echo $a2->protagonista . "<br>";
    echo $a2->capitulos . "<br>";
?>