<?php

require_once __DIR__ . '/../src/integral.php';

const TOLERANCIA = 1e-6;

dataset('casos_integral', [
    'CP-01 constante, intervalo positivo'          => ['5',         1.0,  4.0, 15.0],
    'CP-02 lineal, area neta cero'                 => ['2*x',      -2.0,  2.0, 0.0],
    'CP-03 cuadratica, negativo a positivo'        => ['3*x^2+2',  -1.0,  2.0, 15.0],
    'CP-04 cubica, intervalo negativo'             => ['x^3-4*x',  -3.0, -1.0, -4.0],
    'CP-05 cuadratica, resultado no entero (5/6)'  => ['x^2-x+1',   0.0,  1.0, 5 / 6],
]);

it('calcula correctamente la integral definida', function (string $funcion, float $a, float $b, float $esperado) {
    $obtenido = integral($funcion, $a, $b);

    expect($obtenido)->toEqualWithDelta($esperado, TOLERANCIA);
})->with('casos_integral');

it('devuelve un valor de tipo float', function () {
    expect(integral('5', 1.0, 4.0))->toBeFloat();
});