<?php 
require "connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <style>
        table, tr, th, td {
            border: 2px solid black;
            border-collapse: collapse;
        }
        table {
            margin: auto;
        }
        th {
            background-color: rgb(77, 77, 77);
            color: white;
        }
        tr:nth-child(odd) {
            background-color: lightgray;
        }
        tr {
            text-align: center;
        }
        * {
            font-family: 'Arial';
        }
        td {
            padding: .5rem;
        }
    </style>
</head>
<body>
    <form method="post">
        <label>Zmień cene o <input type="number" name="ile" value="0">%</label>
        <input type="submit" value="Zmień">
    <?php 
    
    if(isset($_POST["ile"])) {
        $x = 1 + $_POST['ile']/100;
        $sql = "UPDATE FILMY SET cena_w_zl = ROUND(GREATEST(1, cena_w_zl * $x), 2);";
        mysqli_query($conn, $sql);
    }

    var_dump($_POST);
    if(isset($_POST["dla_jakiego"])) {
        $id_filmow = [];
        foreach ($_POST as $e) {
            if($e != "ile" && $e != "dla_jakiego") {
                echo($e);
                $id_filmow[] = $e;
            }
        }
        var_dump($id_filmow);
    }
    
    ?>
    <hr>
    <table>
        <tr>
            <th></th>
            <th>Nr</th>
            <th>Tytul</th>
            <th>Kraj</th>
            <th>Gatunek</th>
            <th>Cena</th>
        </tr>
        <?php 
        
        $sql = "SELECT Tytul, Kraj_produkcji, Gatunek, Cena_w_zl, ID_filmu FROM Filmy ORDER BY Cena_w_zl ASC";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) != 0) {
            $licznik = 1;
            // echo("<form method='POST'>");
            while($row = mysqli_fetch_assoc($result)) {
                $cena = $row['Cena_w_zl'];
                echo("<tr>");
                echo("<td><input type='checkbox' name='{$row['ID_filmu']}'></td>");
                echo("<td>$licznik.</td>");
                echo("<td>{$row['Tytul']}</td>");
                echo("<td>{$row['Kraj_produkcji']}</td>");
                echo("<td>{$row['Gatunek']}</td>");
                echo("<td id='cena_$licznik'>{$row['Cena_w_zl']}</td>");
                echo("</tr>");
                $licznik++;
            }
            echo("<input type=submit name='dla_jakiego' value='zmien'>");
            echo("</form>");
        } else {
            echo("brak danych");
        }
        
        ?>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
?>