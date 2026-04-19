<?php
/**
 * consigna1.php — Entidades del lenguaje PHP
 * Variables, Constantes, Funciones, Palabras Reservadas, Operadores
 */

// ── CONSTANTES ────────────────────────────────────────────────────
define('PI',          3.14159);
define('MAX_NOTA',    10);
define('INSTITUCION', 'Universidad Champagnat');

// ── VARIABLES ─────────────────────────────────────────────────────
$edad     = 22;
$promedio = 8.75;
$aprobado = true;
$inicial  = 'M';
$nombre   = "Juan Domingo";
$notas    = [8, 9, 7, 6, 10];

// ── FUNCIONES ─────────────────────────────────────────────────────
function generarReporte(string $nombre, int $legajo, float $promedio, bool $aprobado): string {
    $estado = $aprobado ? 'Aprobado' : 'Desaprobado';
    return "$nombre | Legajo: $legajo | Promedio: $promedio | Estado: $estado";
}

function calcularPromedio(array $notas): float {
    return array_sum($notas) / count($notas);
}

function saludar(string $nombre, string $saludo = "Hola"): string {
    return "$saludo, $nombre!";
}

// ── SALIDA ────────────────────────────────────────────────────────
titulo("1. Variables");
echo "Tipado DINÁMICO e INFERIDO — el tipo lo determina el valor asignado.\n";
echo "Todas las variables llevan \$ como prefijo.\n";
subtitulo("Ejemplos");
echo sprintf("  %-12s %-10s %s\n", "Variable",   "Tipo",    "Valor");
echo sprintf("  %-12s %-10s %s\n", "--------",   "----",    "-----");
echo sprintf("  %-12s %-10s %s\n", "\$edad",     "integer", $edad);
echo sprintf("  %-12s %-10s %s\n", "\$promedio", "float",   $promedio);
echo sprintf("  %-12s %-10s %s\n", "\$aprobado", "boolean", $aprobado ? "true" : "false");
echo sprintf("  %-12s %-10s %s\n", "\$inicial",  "string",  $inicial);
echo sprintf("  %-12s %-10s %s\n", "\$nombre",   "string",  $nombre);
subtitulo("Tipado dinámico en acción");
$dato = 10;   echo "  \$dato = 10     → " . gettype($dato) . "\n";
$dato = "diez"; echo "  \$dato = 'diez' → " . gettype($dato) . "  (sin error)\n";

titulo("2. Constantes");
echo "Se definen con define() o const. No llevan \$. No se pueden reasignar.\n";
echo "  PI          = " . PI          . "\n";
echo "  MAX_NOTA    = " . MAX_NOTA    . "\n";
echo "  INSTITUCION = " . INSTITUCION . "\n";
echo "\n  define('PI', 3.0)  → Warning en runtime (valor original se conserva)\n";
echo   "  PI = 3.0           → Parse error (las constantes no usan \$)\n";

titulo("3. Funciones");
subtitulo("Parámetros formales → reales");
echo "  generarReporte(string \$nombre, int \$legajo, float \$promedio, bool \$aprobado)\n";
$reporte = generarReporte("Juan Domingo", 12345, 7.8, true);
echo "  → $reporte\n";
echo "\n  calcularPromedio([8,9,7,6,10]) → " . calcularPromedio($notas) . "\n";
echo   "  saludar('Luis')               → " . saludar("Luis")           . "\n";
echo   "  saludar('Luis', 'Buenas')     → " . saludar("Luis", "Buenas") . "\n";

titulo("4. Palabras Reservadas");
$kw = [
    "function"  => "Define una función reutilizable",
    "class"     => "Define una clase OOP",
    "echo"      => "Imprime en la salida estándar",
    "foreach"   => "Itera sobre un array",
    "return"    => "Devuelve un valor y termina la función",
    "null"      => "Ausencia de valor",
    "match"     => "Evalúa ramas de forma estricta (PHP 8+)",
    "interface" => "Define un contrato para clases",
    "try/catch" => "Captura y maneja excepciones",
    "namespace" => "Evita colisiones de nombres",
];
foreach ($kw as $p => $d) echo sprintf("  %-12s → %s\n", $p, $d);

titulo("5. Operadores");
$a = 10; $b = 3;
subtitulo("Aritméticos (a=10, b=3)");
$suma=$a+$b; $resta=$a-$b; $mult=$a*$b; $div=round($a/$b,2); $mod=$a%$b; $pot=$a**$b;
echo "  a+b=$suma  a-b=$resta  a*b=$mult  a/b=$div  a%b=$mod  a**b=$pot\n";
subtitulo("Relacionales");
echo "  a>b=" . var_export($a>$b,true) . "  a==b=" . var_export($a==$b,true) . "  a===b=" . var_export($a===$b,true) . "  1<=>2=" . (1<=>2) . "\n";
subtitulo("Lógicos");
echo "  true&&false=" . var_export(true&&false,true) . "  true||false=" . var_export(true||false,true) . "  !true=" . var_export(!true,true) . "\n";
subtitulo("Asignación");
$n = 5;
$n += 3; echo "  5 += 3 → $n\n";
$n -= 2; echo "  8 -= 2 → $n\n";
$n *= 2; echo "  6 *= 2 → $n\n";
$n /= 4; echo "  12 /= 4 → $n\n";
$s = "Hola"; $s .= " Mundo"; echo "  'Hola' .= ' Mundo' → $s\n";
echo "\n  PHP NO permite sobrecarga de operadores definida por el usuario.\n";
