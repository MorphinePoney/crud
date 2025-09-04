<?php
require_once "../db.php";

if (isset($_GET["numid"])) {
    $delete = $db->prepare("DELETE FROM infos WHERE id=:idset");
    $delete-> bindValue(":idset", $_GET["numid"]);
    $delete->execute();
     header('Location: http://localhost/crud/ ');
    };
?>