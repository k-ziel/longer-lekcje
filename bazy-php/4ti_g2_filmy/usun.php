<?php

if(isset($_GET["film"])) {
    $film = $_GET["film"];
    require_once 'connect.php';
    $sql = "DELETE FROM wypozyczenia WHERE ID_wyp='$film';";
    mysqli_query($conn, $sql);
    header('Location: index.php');
}

# DO DOKONCZENIA BO NIE DZIALA !!!!!

?>