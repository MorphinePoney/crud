<?php
require_once "db.php";



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Contact</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <header>
        <h1>Modifier le contact</h1>
    </header>
    <body>
        <form action="./action/modify.php" method="POST">

            <input type="hidden" name="idset" value="<?= $contact['id'];?>">
            <p>
                <label for="Nom">Nom</label>
                <input type="text" name="Firstname" value="<?= $contact['Firstname'];?>">
            </p>
             <p>
                <label for="Prénom">Prénom</label>
                <input type="text" name="Lastname" value="<?= $contact['Lastname'];?>">
            </p>
             <p>
                <label for="Mail">Mail</label>
                <input type="text" name="Mail" value="<?= $contact['Mail'];?>">
            </p>
             <p>
                <label for="Code Postal">Code Postal</label>
                <input type="text" name="Codepostal" value="<?= $contact['Codepostal'];?>">
            </p>
            <p><input type="submit" value="Enregistrer les modifications"></p>


        </form>
    </body>
    
</body>
</html>