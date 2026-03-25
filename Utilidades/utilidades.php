<?php

namespace Utilidades;

class Utilidades
{

    private static function centrar(string $texto, int $largo): string
    {
        $relleno = intval(($largo - strlen($texto)) / 2);
        $textoCentrado = str_repeat(' ', $relleno) . $texto;
        return $textoCentrado;
    }

    public static function linea(int $largo): void
    {
        echo str_repeat('═', $largo) . "\n";
    }

    public static function encabezado(string $titulo, int $largo): void
    {
        self::linea($largo);
        echo self::centrar(strtoupper($titulo), $largo) . "\n";
        self::linea($largo);
    }

    public static function leerNumeroEntero(string $msj): int
    {
        while (true) {
            $numero = intval(readline($msj . ': '));
            if (filter_var($numero, FILTER_VALIDATE_INT) != false) {
                return $numero;
            } else {
                echo 'Debe escribir un numero entero...' . "\n";
            }
        }
    }

    public static function leerNumeroDecimal(string $msj): float {
        while (true) {
            $numero = floatval(readline("$msj: "));
            if (filter_var($numero, FILTER_VALIDATE_FLOAT) != false ) {
                return $numero;
            } else {
                echo 'Debe escribir un numero...' . "\n";
            }
            
        }
    } 
}
