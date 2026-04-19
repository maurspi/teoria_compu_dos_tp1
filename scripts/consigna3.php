<?php
/**
 * consigna3.php — Binding y alcance
 */

// ── QUÉ ES EL BINDING ─────────────────────────────────────────────
titulo("¿Qué es el Binding?");
echo "  BINDING = el momento en que un nombre queda LIGADO a algo concreto.\n\n";
echo "  En programación, los nombres (variables, funciones, tipos) no tienen\n";
echo "  significado por sí solos. El lenguaje necesita asociarlos a algo real:\n";
echo "  un valor, un tipo, una dirección de memoria, un bloque de código.\n";
echo "  ESE acto de asociación se llama BINDING.\n\n";
echo "  Analogía: imaginá que escribís 'el presidente' en un papel.\n";
echo "  Esa frase no tiene un significado fijo — depende de CUÁNDO la leés.\n";
echo "  Si la leés hoy, refiere a una persona. En 10 años, a otra.\n";
echo "  El BINDING es el momento en que 'el presidente' queda atado a alguien.\n\n";
echo "  En código pasa lo mismo:\n";
echo "    \$x = 5;    →  el nombre '\$x' queda LIGADO al valor 5 y al tipo integer\n";
echo "    function f() {}  →  el nombre 'f' queda LIGADO a ese bloque de código\n\n";
echo "  La pregunta clave siempre es: ¿CUÁNDO ocurre esa ligadura?\n";
echo "  Las dos respuestas posibles son:\n\n";
echo "    ┌─────────────────────────────────────────────────────┐\n";
echo "    │  BINDING ESTÁTICO  →  antes de ejecutar (parseo /  │\n";
echo "    │                        compilación). Es fijo.       │\n";
echo "    │  BINDING DINÁMICO  →  mientras el programa corre.   │\n";
echo "    │                        Puede cambiar.               │\n";
echo "    └─────────────────────────────────────────────────────┘\n\n";
echo "  Los siguientes 4 ejemplos muestran estos conceptos en PHP.\n";

// ── 1. BINDING ESTÁTICO DE TIPOS ──────────────────────────────────
titulo("1. Binding estático de tipos");
echo "PHP no tiene binding estático en variables ordinarias.\n";
echo "Pero las funciones con type hints verifican el tipo AL LLAMARLAS (runtime).\n\n";
echo "  function soloEnteros(int \$x): int { return \$x * 2; }\n";
echo "  soloEnteros('hola');  // la sintaxis es válida — el error ocurre al ejecutar\n\n";

function soloEnteros(int $x): int { return $x * 2; }

try {
    soloEnteros("hola");
} catch (TypeError $e) {
    echo "  Error capturado en EJECUCIÓN:\n";
    echo "    " . $e->getMessage() . "\n";
}

echo "\n  Binding: TIEMPO DE EJECUCIÓN.\n";
echo "  PHP es interpretado: no hay fase de compilación que verifique tipos antes.\n";
echo "  El error aparece solo cuando esa línea es efectivamente ejecutada.\n";

// ── 2. BINDING DINÁMICO DE TIPOS ──────────────────────────────────
titulo("2. Binding dinámico de tipos");
echo "En PHP el tipo de una variable queda ligado al VALOR que se le asigna,\n";
echo "y puede cambiar en cualquier momento durante la ejecución.\n\n";

$var = 42;              echo "  \$var = 42           → " . gettype($var) . "\n";
$var = "ahora string";  echo "  \$var = 'texto'      → " . gettype($var) . "\n";
$var = [1, 2, 3];       echo "  \$var = [1,2,3]      → " . gettype($var) . "\n";
$var = 3.14;            echo "  \$var = 3.14         → " . gettype($var) . "\n";
$var = null;            echo "  \$var = null         → " . gettype($var) . "\n";

echo "\n  Binding: TIEMPO DE EJECUCIÓN — se reasigna con cada nueva asignación.\n";
echo "\n  Ventaja: flexibilidad, prototipado rápido, menos código boilerplate.\n";
echo "  Riesgo:  bugs silenciosos. Ejemplo:\n";
echo "    \$total = 100;\n";
echo "    \$total = '50 unidades';   // sigue siendo válido para PHP\n";
echo "    \$total + 10;              // resultado: 60 (PHP convierte el string)\n";
echo "  En sistemas grandes esto puede producir errores muy difíciles de rastrear.\n";

// ── 3. ALCANCE ESTÁTICO (LEXICOGRÁFICO) ───────────────────────────
titulo("3. Alcance estático (lexicográfico)");
echo "El alcance de una variable queda determinado por su POSICIÓN en el código.\n";
echo "PHP NO comparte automáticamente variables globales con las funciones.\n\n";

$mensaje = "SOY GLOBAL";  // variable global

function mostrarMensaje(): void {
    $mensaje = "soy local";   // misma nombre, ámbito completamente separado
    echo "  Dentro de mostrarMensaje(): \$mensaje = '$mensaje'\n";
}

function mostrarMensajeConGlobal(): void {
    global $mensaje;          // acceso explícito a la global
    echo "  Con 'global':               \$mensaje = '$mensaje'\n";
}

mostrarMensaje();
mostrarMensajeConGlobal();
echo "  Fuera de ambas funciones:   \$mensaje = '$mensaje'\n";

echo "\n  La función sin 'global' creó su propia \$mensaje local.\n";
echo "  La global nunca fue tocada — lo confirma el valor afuera.\n";
echo "\n  Binding del alcance: PARSEO (antes de ejecutar).\n";
echo "  PHP fija qué variables son locales o globales al leer la definición\n";
echo "  de la función, no cuando ésta es llamada.\n";

// ── 4. TIEMPO DE VIDA ─────────────────────────────────────────────
titulo("4. Tiempo de vida");
echo "Comparamos tres tipos de variable según cuánto tiempo existen en memoria.\n\n";

$globalPersistente = "existo desde el inicio";  // global: toda la ejecución

function contarLlamadas(): void {
    static $contador = 0;         // estática: persiste entre llamadas
    $local = "nací ahora";        // local: vive solo durante esta llamada
    $contador++;
    echo "  Llamada #$contador — \$local='$local' — \$contador=$contador\n";
}

echo "  \$globalPersistente (antes de llamadas): '$globalPersistente'\n\n";
contarLlamadas();  // $local nace y muere. $contador queda en 1
contarLlamadas();  // $local nace y muere. $contador queda en 2
contarLlamadas();  // $local nace y muere. $contador queda en 3
echo "\n  \$globalPersistente (después de llamadas): '$globalPersistente'\n";

echo "\n  Resumen de tiempos de vida:\n";
echo "  \$local      → existe SOLO durante la llamada (stack frame)\n";
echo "               PHP la destruye al salir de la función\n";
echo "  static \$cnt → existe desde la 1ra llamada hasta fin del script\n";
echo "               PHP la guarda en el segmento de datos estáticos\n";
echo "  \$global     → existe desde su declaración hasta fin del script\n";
echo "               PHP la guarda en la tabla de símbolos global\n";
echo "\n  Gestión de memoria en PHP:\n";
echo "  • Variables locales  → stack (se apila/desapila con cada llamada)\n";
echo "  • Estáticas/globales → segmento de datos persistente\n";
echo "  • Objetos y arrays   → heap, liberados por conteo de referencias + GC\n";
