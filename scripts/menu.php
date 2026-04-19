<?php
/**
 * menu.php — Punto de entrada principal
 * Ejecutar: php menu.php
 */

require 'helpers.php';

while (true) {
    echo "\n╔══════════════════════════════════════╗\n";
    echo   "║     COMPILADORES — MENÚ PRINCIPAL    ║\n";
    echo   "╠══════════════════════════════════════╣\n";
    echo   "║  1. Entidades del lenguaje           ║\n";
    echo   "║  2. Sintaxis y semántica             ║\n";
    echo   "║  3. Binding y alcance                ║\n";
    echo   "║  0. Salir                            ║\n";
    echo   "╚══════════════════════════════════════╝\n";
    echo   "Opción: ";

    $opcion = trim(fgets(STDIN));

    match ($opcion) {
        '1'     => require 'consigna1.php',
        '2'     => require 'consigna2.php',
        '3'     => require 'consigna3.php',
        '0'     => exit("\nHasta luego.\n"),
        default => print("\n  Opción inválida. Ingresá 0, 1, 2 o 3.\n"),
    };
}
