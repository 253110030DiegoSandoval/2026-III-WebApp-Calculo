<?php
// Esta línea le dice a PHP: "a partir de aquí viene código PHP". Siempre va al inicio.

// Carga el archivo src/integral.php, donde vive la función integral() que vamos a probar.
// __DIR__ es la carpeta de este archivo (tests/); "/../src/" significa "sube un nivel y entra a src".
require_once __DIR__ . '/../src/integral.php';

// Guarda el número 0.000001 con el nombre TOLERANCIA_LIMITE (el error máximo que aceptamos).
const TOLERANCIA_LIMITE = 1e-6;

// PRUEBA 1: it('nombre', function () { ... }) define una prueba; el texto es el nombre que verás en la terminal.
it('PL-01: límites iguales (inicio = fin) devuelve 0', function () {
    // Calcula la integral de 3x²+2 de -2 a -2 y verifica que dé 0, con error máximo de TOLERANCIA_LIMITE.
    expect(integral('3*x^2+2', -2, -2))->toEqualWithDelta(0, TOLERANCIA_LIMITE);
}); // Aquí termina la prueba 1.

// PRUEBA 2: si inicio > fin, la función intercambia los límites y cambia el signo del resultado.
it('PL-02: límites invertidos (inicio > fin) cambia el signo', function () {
    // Integral de 2x de 3 a 1: debe dar -8.
    expect(integral('2*x', 3, 1))->toEqualWithDelta(-8, TOLERANCIA_LIMITE);
}); // Aquí termina la prueba 2.

// PRUEBA 3: un intervalo diminuto (ancho de 0.001), donde los errores de decimales podrían notarse.
it('PL-03: intervalo muy pequeño', function () {
    // Integral de 1000x de 0 a 0.001: debe dar 0.0005.
    expect(integral('1000*x', 0, 0.001))->toEqualWithDelta(0.0005, TOLERANCIA_LIMITE);
}); // Aquí termina la prueba 3.

// PRUEBA 4: el término con x² se multiplica por cero, así que la función en realidad es la constante 4.
it('PL-04: coeficiente cero en el término de mayor grado', function () {
    // Integral de 0x²+4 de -3 a -1: es 4 por el ancho (2), o sea 8.
    expect(integral('0*x^2+4', -3, -1))->toEqualWithDelta(8, TOLERANCIA_LIMITE);
}); // Aquí termina la prueba 4.

// PRUEBA 5: un exponente alto (x¹⁰) en un intervalo simétrico alrededor de cero.
it('PL-05: exponente alto en intervalo simétrico', function () {
    // Integral de x¹⁰ de -1 a 1: el valor exacto es 2/11 (≈ 0.181818).
    expect(integral('x^10', -1, 1))->toEqualWithDelta(2 / 11, TOLERANCIA_LIMITE);
}); // Aquí termina la prueba 5.