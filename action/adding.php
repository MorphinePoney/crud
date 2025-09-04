<?php
    require_once "../db.php";
    
    $adding = $db->prepare("INSERT INTO infos (Firstname , Lastname , Mail , Codepostal) VALUES (:Firstname, :Lastname, :Mail, :Codepostal)");

    $adding->bindValue(':Firstname', $_POST['Firstname']);

    $adding->bindValue(':Lastname', $_POST['Lastname']);
    
    if (preg_match_all('/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/',$_POST['Mail']) ) {
        $adding->bindValue(':Mail', $_POST['Mail']);
    }
    else{
        echo "Rentrez une adresse mail valide.";
    }
    if (preg_match_all('/\d{5}/', $_POST['Codepostal'])) {
        $adding->bindValue(':Codepostal', $_POST['Codepostal']);
    }
    else{
        echo "Rentrez un code postal français valide.";
    }
    $adding->execute();

    header('Location: http://localhost/crud/ ');

?>