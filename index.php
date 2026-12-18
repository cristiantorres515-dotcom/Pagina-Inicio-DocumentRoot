<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$raiz=($_SERVER['DOCUMENT_ROOT']);
$ficheros=scandir($raiz);
$cantFile=0;
$cantDir=0; //cantidad
$icono="";//carpeta o fichero
$color=""; //success o warning
$htmlTarjetas=""; //Contendrá las tarjetas
$tipo="";//Directorio o Fichero

foreach ($ficheros as $fichero) {
    //Descarto los ficheros que empiecen por.
    if($fichero[0]=='.'){
        continue;
    }
    if(is_dir("$raiz/$fichero")){
        $cantDir++;
        $icono="📁";
        $color="success";
        $tipo="Directorio";

    }else{
        $cantFile++;
        $icono="📄";
        $color="warning";
        $tipo="Fichero";
    }

    $htmlTarjetas.=<<<HTML
                <!--Tarjeta directorio-->
                    <div class="col-4">
                        <div class="card h-100 border-<?=$color?>">
                            <div class="card-body text-center">
                                <div class="display-4">$icono</div>
                                <h5 class="card-title">$fichero</h5>
                                <p class="card-text text-secondary">$tipo</p>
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
    <title>Explorador de ficheros</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Explorador de ficheros</h1>

    <p>Directorio: <?=$raiz?></p>

    <div class="row g-3">
        <div class="col-6">
            <div class="card border-warning text-center">
                <div class="card-body">
                    <h2><?=$cantDir?></h2>
                    <p>Directorios</p>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-primary text-center">
                <div class="card-body">
                    <h2><?=$cantFile?></h2>
                    <p>Ficheros</p>
                </div>
            </div>
        </div>

        <hr>
        <div class="row g-3">
            <?=$htmlTarjetas?>
        </div>
</body>
</html>