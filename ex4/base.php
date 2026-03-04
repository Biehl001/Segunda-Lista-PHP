<?php

$idade = 10;

function idade(int $idade)
{

    $msg = "";
    if ($idade <= 18) {
        $msg = "menor";

    } else {
        $msg = "maior";
    }

    return $msg;


}

?>