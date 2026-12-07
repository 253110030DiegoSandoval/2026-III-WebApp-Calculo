<?php
// Carga el archivo donde vive la función derivada().
require_once __DIR__ . '/../src/derivada.php';

// Margen de error aceptado (0.0001), porque la derivada se calcula de forma aproximada.
const TOLERANCIA_GENERAL = 1e-4;

// Lista de casos: [función, punto, resultado exacto calculado a mano].
dataset('casos_derivada', [
    // Derivada de una constante: siempre es 0.
    'CP-01 constante'            => ['5',       3.0,  0.0],
    // Derivada de 3x+2: es 3 en cualquier punto.
    'CP-02 lineal'               => ['3*x+2',   4.0,  3.0],
    // Derivada de x^2 es 2x; en x=3 vale 6.
    'CP-03 polinomio grado 2'    => ['x^2',     3.0,  6.0],
    // Derivada de x^3 es 3x^2; en x=2 vale 12.
    'CP-04 polinomio grado 3'    => ['x^3',     2.0, 12.0],
    // Derivada de x^2 es 2x; en x=-3 vale -6.
    'CP-05 punto negativo'       => ['x^2',    -3.0, -6.0],
// Cierra la lista de casos.
]);

// Una sola prueba que se repite con cada caso de la lista.
it('calcula correctamente la derivada', function (string $funcion, float $punto, float $esperado) {
    // Llama a derivada() con la función y el punto del caso.
    $obtenido = derivada($funcion, $punto);
    // Compara contra el resultado exacto, con el margen de error.
    expect($obtenido)->toEqualWithDelta($esperado, TOLERANCIA_GENERAL);
// Cierra la prueba y le pasa la lista de casos.
})->with('casos_derivada');