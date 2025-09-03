<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Content-Type: application/json');

$number = isset($_GET['number']) ? $_GET['number'] : (isset($_POST['number']) ? $_POST['number'] : null);

if ($number === null || !is_numeric($number)) {
    echo json_encode([
        "status" => "error",
        "message" => "Debes enviar un numero usando."
    ]);
    exit;
}

$number = (int)$number;

function getPrimo($numero) {
    $contador = 0;

    for ($i = 1; $i <= $numero; $i++) {
        if ($numero % $i == 0) {
            $contador++;
        }
    }

    if ($contador == 3) {
        return true;
    } else {
        return false;
    }
}

$isPrime = getPrimo($number);

$response = [
    "status" => "success",
    "data" => [
        "number" => $number,
        "es primo" => $isPrime
    ]
];

echo json_encode($response);
