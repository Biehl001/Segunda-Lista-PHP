<?php

function nota(int $nota)
{
    $msg = "";
    if ($nota = 7) {
        $msg = "aprovado";
    } elseif ($nota = 5) {
        $msg = "recuperacao";
    } elseif ($nota < 5) {
        $msg = "reprovado";
    }
}

?>