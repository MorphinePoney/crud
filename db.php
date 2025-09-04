<?php
    $servername = "localhost";
    $username = "root";
    $password = "";

    try {
        $db= new PDO("mysql:host=$servername;dbname=crud", $username , $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } 
    catch (PDOException $e) {
        echo "Erreur" . $e->getMessage();  
    }
?>