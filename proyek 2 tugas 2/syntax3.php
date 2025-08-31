<?php

    echo "Mari Berhitung 1 sampai 10: <br>";

    $i = 1;
    while ($i <= 10) {
        echo $i ."<br>";
        $i++;
        # code...
    }

    echo "<br>Mari berhitung lagi 1 sampai 10: <br>";

    for ($i=1; $i <= 10; $i++) { 
        echo $i ."<br>";
        # code...
    }

    echo "<br> Daftar hewan <br>";

    $hewan = array("ayam", "sapi", "kucing", "buaya", "babi", "angsa");

    foreach ($hewan as $key) {
        echo "$key <br>";
        # code...
    }
?>