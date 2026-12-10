<?php

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "4ti_g2_psy";

    $conn = mysqli_connect($host, $user, $pass, $db);

    if(isset($_POST["id_psa_minus"])) {
        $id_psa = $_POST["id_psa_minus"];
        $sql = "UPDATE psy SET liczba_zdobytych_medali = GREATEST(0, liczba_zdobytych_medali - 1) WHERE psy.id_psa LIKE '$id_psa';";
        mysqli_query($conn, $sql);
    }

    if(isset($_POST["id_psa_plus"])) {
        $id_psa = $_POST["id_psa_plus"];
        $sql = "UPDATE psy SET liczba_zdobytych_medali = liczba_zdobytych_medali + 1 WHERE psy.id_psa LIKE '$id_psa';";
        mysqli_query($conn, $sql);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, td, th {
            border: 2px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Rasa</th>
            <th>Medale</th>
            <th>Dodaj</th>
        </tr>
        <form method='post'>
        <?php 
        $sql = "SELECT * FROM psy";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)) {
            $id_psa = $row["id_psa"];
            $rasa = $row["rasa"];
            $l_medali = $row["liczba_zdobytych_medali"];
            echo("<tr>");
            echo("<td>$id_psa</td>");
            echo("<td>$rasa</td>");
            echo("<td>$l_medali</td>");
            echo("<td><button type='submit' name='id_psa_minus' value='$id_psa'>-</button><button type='submit' name='id_psa_plus' value='$id_psa'>+</button></td>");
            echo("</tr>");
        }
        ?>
        </form>
    </table>
</body>
</html>
<?php 

mysqli_close($conn);

?>