<?php
declare(strict_types=1);

/**
 * Funcion que almacena en un array asociativo con clave cada palabra y valor el numero de veces que esta la palabra
 * @param array $diccionario array asociativo pasado por referencia donde se almacenan el numero de palabras
 * @param string $line Un string que represena cada linea del texto 
 * @return void
 */
function insertWord(array &$diccionario, string $line): void {
    $arrayPalabras = explode(" ", $line);

    foreach($arrayPalabras as $palabra) {
        if(array_key_exists($palabra, $diccionario)) {
            $diccionario[$palabra] += 1;
        }
        else {
            $diccionario[$palabra] = 1;
        }
    }

}

/**
 * Funcion para crear un CSV e insertar los valores almacenados en un array asociativo
 * @param array $diccionario array asociativo pasado por referencia donde se almacenan el numero de palabras
 * @return void
 */
function insertarCSV(array &$diccionario): void{
    $ruta = "FileCSV/estadisticas.csv";
    $file = fopen($ruta, "w+");

    $cabecera = "palabra,frecuencia" . PHP_EOL;

    fwrite($file, $cabecera);

    foreach($diccionario as $clave => $valor) {
        $line = "$clave,$valor" . PHP_EOL;
        fwrite($file, $line);
    }

    fclose($file);
}

$rutaEntrada = "FileCSV/texto.txt";
$fileEntrada = fopen($rutaEntrada, "r");

$diccionario = [];

while(!feof($fileEntrada)) {
    $line = fgets($fileEntrada);

    $line = strtolower($line);
    $line = str_replace([",", "."], "", $line);

    insertWord($diccionario, trim($line));

    insertarCSV($diccionario);
    
}

fclose($fileEntrada);
?>