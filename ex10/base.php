<?php

$notas = [7, 8, 6];

function calcularMedia($notas) {

    $soma = 0;

    foreach ($notas as $nota) {
        $soma += $nota;
    }

    $media = $soma / count($notas);

    return $media;
}

$media = calcularMedia($notas);

if ($media >= 7) {
    $resultado = "Aprovado";
} else {
    $resultado = "Reprovado";
}

?>