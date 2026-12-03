<?php
function integral(string $funcion_a_integrar, float $inicio, float $fin): float
{

    $expr = $funcion_a_integrar;
    $a = $inicio;
    $b = $fin;
    $n = 1000;

    if (!is_finite($a) || !is_finite($b)) {
        throw new \InvalidArgumentException('limites invalidos');
    }
    if (!is_int($n) || $n <= 0) {
        throw new \InvalidArgumentException('n invalido');
    }
    if ($n % 2 !== 0) {
        $n = $n + 1;
    }
    if ($a === $b) {
        $resultado = 0.0;
        return $resultado;
    }
    $signo = 1;
    if ($a > $b) {
        [$a, $b] = [$b, $a];
        $signo = -1;
    }

    $expr = strtolower(trim($expr));
    if ($expr === '') {
        throw new \InvalidArgumentException('funcion invalida');
    }

    $funcionesPermitidas = [
        'sin' => 'sin',
        'cos' => 'cos',
        'tan' => 'tan',
        'asin' => 'asin',
        'acos' => 'acos',
        'atan' => 'atan',
        'sinh' => 'sinh',
        'cosh' => 'cosh',
        'tanh' => 'tanh',
        'exp' => 'exp',
        'ln' => 'log',
        'log' => 'log10',
        'log10' => 'log10',
        'sqrt' => 'sqrt',
        'abs' => 'abs',
    ];
    $constantesPermitidas = [
        'pi' => 'M_PI',
        'e' => 'M_E',
    ];

    $patron = '/\d+(?:\.\d+)?|\.\d+|[a-z_][a-z0-9_]*|[-+*\/^()]/';
    preg_match_all($patron, $expr, $coincidencias);
    $tokens = $coincidencias[0];
    $sobrante = preg_replace($patron, '', $expr);
    if ($sobrante === null || preg_replace('/\s+/', '', $sobrante) !== '') {
        throw new \InvalidArgumentException('función inválida');
    }

    $codigoPhp = [];
    $totalTokens = count($tokens);
    for ($i = 0; $i < $totalTokens; $i++) {
        $token = $tokens[$i];
        $primero = $token[0];

        if (ctype_digit($primero) || $primero === '.') {
            $codigoPhp[] = $token;
        } elseif (ctype_alpha($primero) || $primero === '_') {
            if ($token === 'x') {
                $codigoPhp[] = '$x';
            } elseif (isset($constantesPermitidas[$token])) {
                $codigoPhp[] = $constantesPermitidas[$token];
            } elseif (
                isset($funcionesPermitidas[$token])
                && ($tokens[$i + 1] ?? '') === '('
            ) {
                $codigoPhp[] = $funcionesPermitidas[$token];
            } else {
                throw new \InvalidArgumentException('función inválida');
            }
        } elseif ($token === '^') {
            $codigoPhp[] = '**';
        } else {
            $codigoPhp[] = $token;
        }
    }
    $expresionPhp = implode(' ', $codigoPhp);

    try {
        $f = eval(
            'return static function (float $x): float { return (float) ('
            . $expresionPhp
            . '); };'
        );
    } catch (\ParseError $e) {
        throw new \InvalidArgumentException('sintaxis inválida');
    }

    $evaluar = static function (float $x) use ($f): float {
        try {
            $valor = $f($x);
        } catch (\Throwable $e) {
            throw new \DomainException('f no definida en x = ' . $x);
        }

        if (!is_finite($valor)) {
            throw new \DomainException('f no definida en x = ' . $x);
        }

        return $valor;
    };

    $h = ($b - $a) / $n;
    $suma = $evaluar($a) + $evaluar($b);

    for ($i = 1; $i <= $n - 1; $i++) {
        $x = $a + $i * $h;
        $fx = $evaluar($x);

        if ($i % 2 !== 0) {
            $suma = $suma + 4 * $fx;
        } else {
            $suma = $suma + 2 * $fx;
        }
    }
    $resultado = $signo * ($h / 3) * $suma;
    return $resultado;
}
