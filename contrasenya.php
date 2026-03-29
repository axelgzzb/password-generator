<?php

$length   = intval($_POST['length']);
$numbers  = intval($_POST['numbers']);
$specials = intval($_POST['specials']);

// Validar
if ($numbers + $specials > $length -2) {
    die("<div style='font-family:Arial; padding:20px; color:#088110'>
        <h2>Error!</h2>
        <p>La longitud establerta és massa curta per a les característiques aplicades.</p>
        <a href='index.html' class='btn btn-success'>Tornar</a>
      </div>");
}

$upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$lower = "abcdefghijklmnopqrstuvwxyz";
$digits = "0123456789";
$symbols = "!@#$%^&*()_-+=<>?";
$password = "";

// majúscula + minúscula
$password .= $upper[rand(0, strlen($upper)-1)];
$password .= $lower[rand(0, strlen($lower)-1)];

// números
for ($i = 0; $i < $numbers; $i++) {
    $password .= $digits[rand(0, strlen($digits)-1)];
}

// caràcters especials
for ($i = 0; $i < $specials; $i++) {
    $password .= $symbols[rand(0, strlen($symbols)-1)];
}

// lletres
$remaining = $length - strlen($password);
$letters = $upper . $lower;

for ($i = 0; $i < $remaining; $i++) {
    $password .= $letters[rand(0, strlen($letters)-1)];
}

// barrejar
$password = str_shuffle($password);

?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Contrasenya Generada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .text-password {
            font-family: monospace;
            font-size: 1.25rem;
            color: #088110;
        }
        .btn-success {
            background-color: #088110;
            border-color: #088110;
        }
        .btn-success:hover {
            background-color: #065c0a;
            border-color: #065c0a;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card card-result p-4 shadow-sm">
        <h2 class="text-success">Contrasenya forta generada:</h2>
        <p class="text-password"><?= htmlspecialchars($password) ?></p>
        <a href="index.html" class="btn btn-success mt-3">Tornar</a>
    </div>
</div>
</body>
</html>
