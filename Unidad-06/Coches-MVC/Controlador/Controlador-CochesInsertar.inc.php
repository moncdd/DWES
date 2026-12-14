<?php


if($_SERVER["REQUEST_METHOD"] === "GET")
    include_once("Coches-MVC\Vista\Vista-CochesInsertar.php");
else if($_SERVER["REQUEST_METHOD"] === "POST")
{
    // Incluimos la biblioteca de funciones
    require_once("Coches-MVC\Modelo\Modelo-Coches.inc.php");
    $coche = $_POST["coche"];
    insertar($coche);
    header("Location: index.php");
    exit();
}
?>