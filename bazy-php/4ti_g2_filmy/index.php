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
    <table>
        <form method="post">
            <button type="submit" value='odznacz' name='zaznaczenie'>Odznacz wszystko</button> <br>
            <button type="submit" value='zaznacz' name='zaznaczenie'>Zaznacz wszystko</button> <br>
            <button type="submit" value='inwersja' name='inwersja'>Odwróc zaznaczenie</button>
            <hr>
        <tr>
            <th>Tytul</th>
            <th>Kraj</th>
            <th>Gatunek</th>
            <th>Cena</th>
            <th><input type="submit" value="-" name='akcja'><input type="submit" value="+" name='akcja'></th>
        </tr>
        <?php 
        if(isset($_POST["wybrany"]) && isset($_POST["akcja"])) {
            $co_temp = implode("','", $_POST["wybrany"]);
            $co = "'$co_temp'";
            if($_POST["akcja"] == "+") {
                $sql = "UPDATE filmy SET cena_w_zl=cena_w_zl+0.01 WHERE id_filmu IN ($co);";
            } elseif($_POST["akcja"] == "-") {
                $sql = "UPDATE filmy SET cena_w_zl=cena_w_zl-0.01 WHERE id_filmu IN ($co);";
            }
            mysqli_query($conn, $sql);
            // echo("$sql, $co");
        };
        $sql = "SELECT Tytul, Kraj_produkcji, Gatunek, Cena_w_zl, ID_filmu FROM Filmy ORDER BY Tytul ASC";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) != 0) {
            // echo("<form method='POST'>");
            while($row = mysqli_fetch_assoc($result)) {
                $cena = number_format($row['Cena_w_zl'], 2);
                echo("<tr>");
                echo("<td>{$row['Tytul']}</td>");
                echo("<td>{$row['Kraj_produkcji']}</td>");
                echo("<td>{$row['Gatunek']}</td>");
                echo("<td>$cena</td>");
                if(isset($_POST["zaznaczenie"])) {
                    $zaznaczenie = $_POST["zaznaczenie"];
                    if($zaznaczenie == "zaznacz") {
                        $checked = "checked";
                    } elseif($zaznaczenie == "odznacz") {
                        $checked = "";
                    }
                } else {
                    $checked = '';
                    if(isset($_POST['wybrany']) AND in_array($row['ID_filmu'], $_POST["wybrany"])) {
                            $checked = "checked";
                    }
                }
                if(isset($_POST["inwersja"])) {
                    if($checked == '') {
                        $checked = "checked";
                    } elseif($checked == "checked") {
                        $checked = "";
                    }
                }

                echo("<td><input type='checkbox' name='wybrany[]' value='{$row['ID_filmu']}' $checked></td>");
                echo("</tr>");
            }
        } else {
            echo("brak danych");
        }
        
        ?>
        </form>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
?>