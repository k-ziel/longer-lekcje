<?php
require_once "connect.php";

if(isset($_POST["film"])) {
    $wybrany_film = $_POST["film"];
} else {
    $wybrany_film = '%';
}

if(isset($_POST["klient"])) {
    $wybrany_klient = $_POST["klient"];
} else {
    $wybrany_klient = '%';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <form method="post">
            <label>Film <select name="film">
                <option value="%">Wszystkie</option>
                <?php 
                $sql = 'SELECT DISTINCT Tytul, ID_filmu FROM filmy ORDER BY Tytul ASC;';
                $result = mysqli_query($conn, $sql);
                if(mysqli_num_rows($result) != 0) {
                    echo("\n");
                    while($row = mysqli_fetch_assoc($result)) {
                        $tytul = $row["Tytul"];
                        $id_filmu = $row["ID_filmu"];
                        echo("\t\t\t\t<option value='$id_filmu'>$tytul</option>\n");
                    }
                }
                ?>
            </select></label>
            <label>Klient <select name="klient">
                <option value="%">Wszystkie</option>
                <?php 
                $sql = 'SELECT DISTINCT * FROM klienci ORDER BY nazwisko ASC;';
                $result = mysqli_query($conn, $sql);
                if(mysqli_num_rows($result) != 0) {
                    echo("\n");
                    while($row = mysqli_fetch_assoc($result)) {
                        $imie = $row['Imie']." ".$row['Nazwisko'];
                        $pesel = $row["Pesel"];
                        echo("\t\t\t\t<option value='$pesel'>$imie</option>\n");
                    }
                }
                ?>
            </select></label>
            <input type="submit" value="Wypożycz">
        </form>
    </header>
    <?php 
    
    if($wybrany_film != '%' && $wybrany_klient != '%') {
        $dzisiejsza_data = date('Y-m-d');

        $sql = "INSERT INTO wypozyczenia VALUES (NULL, '$dzisiejsza_data','$wybrany_film', '$wybrany_klient');";
        mysqli_query($conn, $sql);
    }

    ?>
    <table>
        <tr>
            <th>Data wypożyczenia</th>
            <th>Tytuł</th>
            <th>Klient</th>
            <th></th> 
        </tr>
        <?php 
        $sql = 'SELECT Data_wyp, Tytul, Imie, Nazwisko, ID_wyp FROM wypozyczenia INNER JOIN klienci USING(pesel) INNER JOIN filmy USING(id_filmu) ORDER BY Data_wyp DESC;';
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) != 0) {
            $first = False;                 # TO JEST LARP
            while($row = mysqli_fetch_assoc($result)) {
                $data = $row['Data_wyp'];
                $tytul = $row['Tytul'];
                $imie = $row['Imie']." ".$row['Nazwisko'];
                $id_filmu = $row["ID_wyp"];
                if($first == False) {       # TO JEST LARP
                    echo("<tr>\n");         # TO JEST LARP
                    $first = True;          # TO JEST LARP
                } else {                    # TO JEST LARP
                    echo("\t\t<tr>\n");     # TO JEST LARP
                }                           # TO JEST LARP
                    echo("\t\t\t<td>$data</td>\n");
                    echo("\t\t\t<td>$tytul</td>\n");
                    echo("\t\t\t<td>$imie</td>\n");
                    echo("\t\t\t<td><a href=./usun.php?film=$id_filmu>Usuń</a></td>\n");
                        # DO DOKONCZENIA BO NIE DZIALA !!!!!
                echo("\t\t</tr>\n");
            }
        } else {
            echo("brak wyników");
        }
        ?>
    </table>
</body>
</html>
<?php mysqli_close($conn); ?>