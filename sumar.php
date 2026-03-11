<?php

declare(strict_types = 1);

function main() : void {
    linea(36);
    echo centrar(strtoupper("jeloudah"), 36) . "\n";
    linea(36);
}

function centrar(string $texto, int $largo) : string {
    $relleno = intval(($largo - strlen($texto)) / 2);
    $textoCentrado = str_repeat(" ", $relleno) . $texto;
    return $textoCentrado;
}

function linea(int $largo) : void {
    echo str_repeat("═", $largo) . "\n";
}


main();