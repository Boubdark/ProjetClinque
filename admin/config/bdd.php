<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


function BDD() {
    $server   = "localhost";
    $dbname   = "clinique";
    $port     = "3306";
    $user     = "root";
    $password = "";

    try {
        $pdo = new PDO(
            "mysql:host=$server;port=$port;dbname=$dbname;charset=utf8mb4",
            $user,
            $password
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;

    } catch (PDOException $e) {
        die("Erreur connexion BDD : " . $e->getMessage());
    }
}
