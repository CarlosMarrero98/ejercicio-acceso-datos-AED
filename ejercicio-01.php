<?php

declare(strict_types=1);

function calculadora($z1, $z2, $operador): mixed {
    switch($operador){
        case "suma" :
            return $z1 + $z2;

        case "resta" :
            return $z1 - $z2;

        case "producto" :
            return $z1 * $z2;

        case "division" :
            if($z2 === 0) {
                return "No se puede dividir por 0";
            }

            return $z1 / $z2;

        default :
            return "Operacion no soportada $operador";
    }
}

$rutaEntrada = "FileCSV/ops.csv";
$fileEntrada = fopen($rutaEntrada, "r");

$cabecera = fgets($fileEntrada);
$cabecera = trim($cabecera) . ",resultado" . PHP_EOL;

$rutaSalida = "FileCSV/resultado.csv";
$fileSalida = fopen($rutaSalida, "w+");

fwrite($fileSalida, $cabecera);

while(!feof($fileEntrada)) {
    $arrayLine = fgetcsv($fileEntrada);

    $lineSalida = "";

    if(count($arrayLine) !== 3) {
        $lineSalida = "Formato de linea no valido" . PHP_EOL;
        fwrite($fileSalida, $lineSalida);
        continue;
    }

    $result = calculadora((int) $arrayLine[0], (int) $arrayLine[1], (String) $arrayLine[2]);

    $lineSalida = $arrayLine[0] . ",". $arrayLine[1] . "," . $arrayLine[2] . "," . $result . PHP_EOL;

    fwrite($fileSalida,  $lineSalida);

}

fclose($fileEntrada);
fclose($fileSalida);

?>