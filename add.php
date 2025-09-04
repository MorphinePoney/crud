

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter contact</title>
    <link rel="stylesheet" href="../assets/style/style.css">
</head>
<body>
    <header>
        <h1>Ajouter un contact</h1>
    </header>
    <body>
        <form action="./action/adding.php" method="POST">

            <p>
                <label for="Nom">Nom</label>
                <input type="text" name="Firstname">
            </p>
             <p>
                <label for="Prénom">Prénom</label>
                <input type="text" name="Lastname">
            </p>
             <p>
                <label for="Mail">Mail</label>
                <input type="text" name="Mail">
            </p>
             <p>
                <label for="Code Postal">Code Postal</label>
                <input type="text" name="Codepostal">
            </p>
            <p><input type="submit" value="Ajouter"></p>


        </form>
    </body>
    
</body>
</html>