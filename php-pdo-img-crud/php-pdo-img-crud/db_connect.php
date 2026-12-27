<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=img_crud",'root','');
   // new PDO("mysql:host=localhost;dbname=demo", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    // echo "Connect Successfully. Host info: " .$conn->getAttribute(constant("PDO::ATTR_CONNECTION_STATUS"));
}catch (PDOException $e){
    die("ERROR: Could not connect. " . $e->getMessage());
}