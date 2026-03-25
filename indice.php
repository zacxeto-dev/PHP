<?php

declare(strict_types=1);

require_once 'Utilidades/utilidades.php';

use Utilidades\Utilidades as Util;

function main(): void
{

    Util::encabezado('Calculadora indice de masa corporal', 50);
    $peso = Util::leerNumeroDecimal('Ingresa tu peso(kg)');
    $altura = Util::leerNumeroDecimal('Ingresa tu altura(mts)');
}

main();
