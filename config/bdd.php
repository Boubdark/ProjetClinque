<?php

    function bdd() {
         $server='localhost';
     $dbname='clinique';
     $port='3306';
     $password="";
     $host="root";
    try {
        $pdo=new PDO("mysql:host=$server;port=$port;dbname=$dbname",$host,$password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOExecption $e) {
       die( 'la connexion a echoué' );
    }
    }
  
?>
