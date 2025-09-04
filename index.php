<?php
require_once "db.php";

$sql = $db->prepare("SELECT * FROM infos;");
$sql->execute();
$sql->setFetchMode(PDO::FETCH_ASSOC);
$infos = $sql->fetchAll();
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
    <link rel="stylesheet" href="./assets/style/style.css">
</head>

<body>
    <header>
        <h1>Crud</h1>
    </header>
    <main>
        <table>
            <tr>
                <td>
                    Nom
                </td>
                <td>
                    Prénom
                </td>
                <td>
                    Mail
                </td>
                <td>
                    Code postal
                </td>
            </tr>
            <?php foreach ($infos as $info) : ?>
                <form action="./action/modify.php" method="POST">
                    <tr>
                        <?php if(isset($_GET["numid"]) && $_GET["numid"] == $info["id"]): ?>
                        <td><input type="text" name="Firstname" value="<?= htmlspecialchars($info["Firstname"]) ?>"></td>
                        <td><input type="text" name="Lastname" value="<?= htmlspecialchars($info["Lastname"]) ?>"></td>
                        <td><input type="text" name="Mail" value="<?= htmlspecialchars($info["Mail"]) ?>"></td>
                        <td><input type="text" name="Codepostal" value="<?= htmlspecialchars($info["Codepostal"]) ?>"></td>
                        <td>
                        <input type="hidden" name="id" value="<?= $info["id"]?>">    
                        <button type="submit" name="modify" value="<?= $info["id"]?>">Valider</button>
                        </td>
                        <td><a href="./action/delete.php?numid=<?= $info["id"] ?>">Supprimer</a></td>
                            </form>
                        <?php else :?>
                        <td><?= htmlspecialchars($info["Firstname"]) ?></td>
                        <td><?= htmlspecialchars($info["Lastname"]) ?></td>
                        <td><?= htmlspecialchars($info["Mail"]) ?></td>
                        <td><?= htmlspecialchars($info["Codepostal"]) ?></td>
                        <td><a href="?numid=<?= $info["id"] ?>">Modifier</a></td>
                        <td><a href="./action/delete.php?numid=<?= $info["id"] ?>">Supprimer</a></td>
                    </tr>
                
                <?php endif;?>
            <?php endforeach; ?>
        </table>
        <p><a href="./add.php" id="linkadd">Ajouter</a></p>
    </main>

</body>

</html>