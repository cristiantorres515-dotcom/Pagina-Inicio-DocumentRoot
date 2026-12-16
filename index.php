<?php
//Declaro un array con los 6 lenguajes
$lenguajes = [
    "PHP" => 1995,
    "Java" => 1995,
    "Python" => 1991,
    "JavaScript" => 1995,
    "C" => 1972,
    "Kotlin" => 2011
];
$numeroLenguajes = count($lenguajes);
//$numeroLenguajes = sideof($lenguajes);

$html_tarjetas_lenguajes = "";

$year_actual =(int) date("Y");

foreach ($lenguajes as $lenguaje => $year) {
    $diff = $year_actual - $year;
    $html_tarjetas_lenguajes.=<<<HTML
<div class="col-4">
 <div class="card h-100">
        <div class="card-body text-center">
            <div class="display-6 text-primary">&lt;/&gt;</div>
            <h3 class="card-title">$lenguaje</h3>
            <p class="card-text text-secondary">Año de aparición</p>
            <p class="fs-4 fw-bold">$year</p>
            <p class="card-text text-secondary">
                Hace $diff años
            </p>
        </div>
    </div>
    </div>

HTML;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Lenguajes de programación</h1>

    <p>Tenemos <?=$numeroLenguajes?> lenguajes en nuestro catálogo.</p>

    <hr>
    <div class="row g-3">
    <?=$html_tarjetas_lenguajes?>
    </div>
    </div>
</body>
</html>
