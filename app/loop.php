<?php

echo "Iniciando carga...\n";

$data = [];

while (true) {

    // Consumir CPU
    for ($i = 0; $i < 1000000; $i++) {
        sqrt($i);
    }

    // Consumir RAM
    $data[] = str_repeat("A", 1024 * 1024);

    // Limitar RAM para no matar el host
    if (count($data) > 50) {
        array_shift($data);
    }

    echo "CPU + RAM trabajando...\n";

    usleep(100000);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop</title>
</head>

<body>
    <h1>Hola mundo !!</h1>
    <p>Esto es un loop de php</p>
</body>

</html>