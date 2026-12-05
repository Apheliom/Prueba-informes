<?php

$host = getenv('DB_HOST') ?: '127.0.0.1';
$puerto = getenv('DB_PORT') ?: '3306';
$usuario = getenv('DB_USER') ?: 'root';
$passwordEnv = getenv('DB_PASS');
$password = $passwordEnv !== false ? $passwordEnv : '';
$baseDatos = getenv('DB_NAME') ?: 'bd_informes_ministeriales';

try {

    $conexion = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    die('No se pudo establecer la conexión con la base de datos.');

}