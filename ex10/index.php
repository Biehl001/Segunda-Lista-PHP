<?php

require_once "base.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2>Notas:
        <?= implode(", ", $notas) ?>
    </h2>

    <p>Média:
        <?= $media ?>
    </p>

    <p>Resultado:
        <?= $resultado ?>
    </p>

</body>

</html>