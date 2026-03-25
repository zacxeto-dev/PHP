<?php

declare(strict_types=1);

require_once 'Utilidades/utilidades.php';

use Utilidades\Utilidades as Util;

function main(): void
{

    Util::encabezado('Calculadora indice de masa corporal', 50);
    $peso = Util::leerNumeroDecimal('Ingresa tu peso(kg)');
    $altura = Util::leerNumeroDecimal('Ingresa tu altura(mts)');
    $imc = calcularIMC($peso, $altura);
    $imc = round($imc, 2);
    Util::linea(50);
    echo "El indice de masa corporal es $imc \n";
    Util::linea(50);
}

function calcularIMC(float $peso, float $altura): float {
    return $peso / pow($altura, 2);
}

main();
