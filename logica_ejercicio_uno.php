<?php
function procesarLista($lista) {
    $numerosUnicos = [];

    foreach ($lista as $num) {
        if (!in_array($num, $numerosUnicos)) {
            $numerosUnicos[] = $num;
        }
    }

    $n = count($numerosUnicos);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($numerosUnicos[$j] > $numerosUnicos[$j + 1]) {
                
                $temp = $numerosUnicos[$j];
                $numerosUnicos[$j] = $numerosUnicos[$j + 1];
                $numerosUnicos[$j + 1] = $temp;
            }
        }
    }

    $sumaPares = 0;
    foreach ($numerosUnicos as $num) {
        if ($num % 2 == 0) {
            $sumaPares += $num;
        }
    }

    return $sumaPares;
}

$entrada = [5, 2, 7, 2, 4, 5, 10];
$salida = procesarLista($entrada);
echo $salida;
?>
