<?php

    $file = fopen(__DIR__ . '/nomes.txt', 'w');

    fwrite($file, "Carlos \n");
    fwrite($file, "Júlio \n");

    fclose($file);