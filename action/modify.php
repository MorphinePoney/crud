<?php
require_once "../db.php";

$modify= $db->prepare("UPDATE infos SET Firstname=:Firstname, Lastname=:Lastname, Mail=:Mail, Codepostal=:Codepostal WHERE id=:idset");

$modify->bindValue('idset', $_POST['id']);

$modify->bindValue('Firstname', $_POST['Firstname']);

$modify->bindValue('Lastname', $_POST['Lastname']);

 if (preg_match_all('/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/',$_POST['Mail']) ) {
        $modify->bindValue(':Mail', $_POST['Mail']);
    }
    else{
        echo "Rentrez une adresse mail valide.";
    }
    if (preg_match_all('/\d{5}/', $_POST['Codepostal'])) {
        $modify->bindValue(':Codepostal', $_POST['Codepostal']);
    }
    else{
        echo "Rentrez un code postal français valide.";
        
    }    

$modify->execute();

header('Location: http://localhost/crud/ ');
?>