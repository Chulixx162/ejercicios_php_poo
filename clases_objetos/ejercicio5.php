<?php
    class Jugador {
        public string $nombre;
        public string $equipo;
        public int $dorsal;
    }

    $j1 = new Jugador();
    $j1->nombre = "Lionel Messi";
    $j1->equipo = "Inter Miami";
    $j1->dorsal = 10;

    echo $j1->nombre . "<br>";
    echo $j1->equipo . "<br>";
    echo $j1->dorsal . "<br>";

    $j2 = new Jugador();
    $j2->nombre = "Luis Díaz";
    $j2->equipo = "Liverpool";
    $j2->dorsal = 7;

    echo "<br>";
    echo $j2->nombre . "<br>";
    echo $j2->equipo . "<br>";
    echo $j2->dorsal . "<br>";
?>