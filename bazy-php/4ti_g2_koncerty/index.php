<?php

require_once 'connect.php'

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, th, td {
            border: 2px solid black;
            border-collapse: collapse;
        }
        html {
            font-family: Tahoma;
        }

        tr{
            /* background-color: #0000003d; */
            mix-blend-mode: difference;
            color: white;
        }

        th {
            background-color: black;
            color: white
        }

        table {
            background-image: url('https://i.ytimg.com/vi/CaryjOdYFa0/maxresdefault.jpg');
            image-rendering: pixelated;
            background-size: 100vw 100vh;
        }

        td {
            padding: 1rem;
            text-shadow: 0 2px black;

        }

        table {
            margin: auto;
        }
    </style>
</head>
<body>
    <form method="post">
        <label>Zespół <select name="zespoly" require>
            <option value="%">Wybierz coś</option>
            <?php 
            $sql = 'SELECT DISTINCT id_zespolu, nazwa FROM zespoly ORDER BY nazwa ASC;';
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) != 0) {
                echo("\n");
                while($row = mysqli_fetch_assoc($result)) {
                    $nazwa_zespolu = $row["nazwa"];
                    $id_zespolu = $row["id_zespolu"];
                    echo("\t\t\t\t<option value='$id_zespolu'>$nazwa_zespolu</option>\n");
                }
            }
            ?>
        </select></label><br>
        <label>Miasto <select name="miasta" require>
            <option value="%">Wybierz coś</option>
            <?php 
            $sql = 'SELECT DISTINCT kod_miasta, miasto FROM miasta ORDER BY miasto ASC;';
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) != 0) {
                echo("\n");
                while($row = mysqli_fetch_assoc($result)) {
                    $nazwa_miasta = $row["miasto"];
                    $id_miasta = $row["kod_miasta"];
                    echo("\t\t\t\t<option value='$id_miasta'>$nazwa_miasta</option>\n");
                }
            }
            ?>
        </select></label><br>
        <label><input type="date" name="data" require></label><br>
        <input type="submit" value="Dodaj koncert">
    </form>
    <?php
    
    if(isset($_POST["data"]) && isset($_POST["zespoly"]) && isset($_POST["miasta"])) {
        $wybrana_data = $_POST["data"];
        $wybrane_miasto = $_POST["miasta"];
        $wybrany_zespol = $_POST["zespoly"];

        $sql = "INSERT INTO koncerty VALUES(NULL, '$wybrany_zespol', '$wybrane_miasto', '$wybrana_data');";
        mysqli_query($conn, $sql);    
    }

    ?>
    <table>
        <tr>
            <th>Data</th>
            <th>Miasto</th>
            <th>Nazwa zespołu</th>
        </tr>
        <?php 
        $sql = 'SELECT koncerty.data, miasta.miasto, zespoly.nazwa FROM koncerty INNER JOIN miasta USING(kod_miasta) INNER JOIN zespoly USING(id_zespolu) ORDER BY koncerty.data DESC;';
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) != 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $data = $row['data'];
                $miasto = $row['miasto'];
                $zespol = $row['nazwa'];
                    echo("\t\t\t<td>$data</td>\n");
                    echo("\t\t\t<td>$miasto</td>\n");
                    echo("\t\t\t<td>$zespol</td>\n");
                echo("\t\t</tr>\n");
            }
        } else {
            echo("brak wyników");
        }
        ?>
    </table>
</body>
</html>