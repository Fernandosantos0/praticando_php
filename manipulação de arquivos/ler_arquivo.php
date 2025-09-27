<?php

    define('CAMINHO', __DIR__ . '/ler_material.txt');

    if(!file_exists(CAMINHO)) {
        echo "O arquivo não existe";
        return;
    }

    $file = fopen(CAMINHO, 'r');

    while(!feof($file)) {
        echo fgets($file) . '<br>';
    }

    fclose($file);

