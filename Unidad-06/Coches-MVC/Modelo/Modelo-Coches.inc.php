<?php

require_once(".env");


/**
 * Crear conexión PDO
 */
function crearConexion()
{
    global $host, $username, $password, $dbname;

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_BOTH);

        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}


/**
 * Consultar 
 */
function consultar($pag,$numTuplas)
{
    $pdo = crearConexion();

    $sql = "SELECT * FROM coches LIMIT $pag,$numTuplas";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

function contarRegistros() {
    $pdo = crearConexion();

    $sql = "SELECT COUNT(*) AS total FROM coches";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    return $fila["total"];
}

function insertar($coche)
{
    $pdo = crearConexion();

    $sql = "INSERT INTO coches (coche) VALUES (?)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(1, $coche);

    return $stmt->execute();
}

//insertar("otro");
?>