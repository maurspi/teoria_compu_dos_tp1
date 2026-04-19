<?php
/**
 * helpers.php — Funciones de presentación compartidas
 */

function titulo(string $texto): void {
    $pad = str_repeat(' ', max(0, 36 - strlen($texto)));
    echo "\n╔══════════════════════════════════════╗\n";
    echo   "║  " . strtoupper($texto) . $pad . "║\n";
    echo   "╚══════════════════════════════════════╝\n";
}

function subtitulo(string $texto): void {
    echo "\n── $texto ──\n";
}
