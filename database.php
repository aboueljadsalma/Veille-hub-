<?php
$dsn = 'mysql:host=127.0.0.1;port=3309;dbname=veillehub;charset=utf8mb4';

try{

   $pdo = new PDO($dsn, 'root', 'root', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

   ]);
}catch (PDOException $err ){
    die('connexion impossible' .$err->getMessage());
}