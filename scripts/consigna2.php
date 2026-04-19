<?php
/**
 * consigna2.php — Reglas sintácticas, semántica y errores
 */

// ── PROGRAMA DE EJEMPLO ───────────────────────────────────────────
// Incluye: variables de distintos tipos, if/else, for, función

function esMayorDeEdad(int $edad): string {
    if ($edad >= 18) {
        return "Mayor de edad";
    } else {
        return "Menor de edad";
    }
}

titulo("Programa de ejemplo");
echo "Incluye: variables, if/else, for, foreach y función con type hints.\n";

$alumnos = ["Ana" => 20, "Bruno" => 15, "Carla" => 18]; // array asociativo
$mayores = 0;                                            // integer

subtitulo("Ejecución del for (3 vueltas)");
for ($i = 1; $i <= 3; $i++) {
    echo "  Vuelta $i\n";
}

subtitulo("Ejecución del foreach + if/else + función");
foreach ($alumnos as $nombre => $edad) {
    $estado = esMayorDeEdad($edad);           // llamada a la función
    echo "  $nombre ($edad años) → $estado\n";
    if ($estado === "Mayor de edad") $mayores++;
}
echo "  Total mayores de edad: $mayores\n";

// ── 1. REGLAS SINTÁCTICAS ─────────────────────────────────────────
titulo("1. Reglas sintácticas observadas");
echo "  • Bloques delimitados con llaves { } — la indentación NO es significativa\n";
echo "  • Cada sentencia termina en punto y coma  ;\n";
echo "  • Variables siempre con prefijo  \$  (sin él, PHP no las reconoce)\n";
echo "  • Tipado INFERIDO en variables: \$edad = 20  →  PHP decide que es integer\n";
echo "  • Type hints opcionales en funciones: function f(int \$x): string { ... }\n";
echo "  • SENSIBLE a mayúsculas en variables:  \$edad ≠ \$Edad ≠ \$EDAD\n";
echo "  • NO sensible en funciones nativas:    strlen() = STRLEN() = Strlen()\n";

// ── 2. SEMÁNTICA ──────────────────────────────────────────────────
titulo("2. Significado semántico de cada sección");
echo "  \$alumnos   → array creado en memoria; persiste hasta que el script termine\n";
echo "  \$mayores   → acumulador; su valor cambia en cada iteración del foreach\n";
echo "  for        → repite 3 veces un bloque; \$i se crea, incrementa y destruye\n";
echo "  foreach    → en cada vuelta enlaza \$nombre y \$edad al par actual del array\n";
echo "  if/else    → en EJECUCIÓN evalúa \$edad >= 18 y elige una rama (semántica dinámica)\n";
echo "  función    → crea un entorno propio; \$edad dentro es independiente de la de afuera\n";
echo "\n  Semántica DINÁMICA: el significado real se determina al ejecutar, no al parsear.\n";
echo "  Ejemplo: \$estado vale 'Mayor de edad' para Ana pero 'Menor de edad' para Bruno.\n";

// ── 3. ERRORES INTENCIONALES ──────────────────────────────────────
titulo("3. Errores intencionales documentados");

subtitulo("Error SINTÁCTICO (simulado — no ejecutado)");
echo "  Código con error:\n";
echo "    if (\$edad >= 18  echo 'ok';    ← falta el ) de cierre\n\n";
echo "  Mensaje real de PHP:\n";
echo "    Parse error: syntax error, unexpected token \"echo\" on line N\n\n";
echo "  Fase: PARSER — PHP detecta esto ANTES de ejecutar cualquier línea.\n";
echo "  El intérprete no puede construir el árbol sintáctico y aborta.\n";

subtitulo("Error SEMÁNTICO (ejecutado con try/catch)");
echo "  Código con error:\n";
echo "    function sumar(int \$a, int \$b): int { return \$a + \$b; }\n";
echo "    sumar('hola', [1,2,3]);   ← tipos incorrectos, sintaxis válida\n\n";

function sumar(int $a, int $b): int { return $a + $b; }
try {
    sumar("hola", [1, 2, 3]);
} catch (TypeError $e) {
    echo "  Mensaje real capturado:\n";
    echo "    " . $e->getMessage() . "\n\n";
}
echo "  Fase: EJECUCIÓN — la sintaxis es perfectamente válida.\n";
echo "  PHP lee el código sin problema, pero al llamar a la función\n";
echo "  detecta que el SIGNIFICADO es incorrecto (tipos incompatibles).\n";

subtitulo("Diferencia conceptual");
echo "  Sintáctico → rompe la FORMA del lenguaje\n";
echo "               El intérprete no puede leer ni ejecutar nada del script\n";
echo "  Semántico  → rompe el SIGNIFICADO en tiempo de ejecución\n";
echo "               El script arranca, pero falla cuando el error es alcanzado\n";
