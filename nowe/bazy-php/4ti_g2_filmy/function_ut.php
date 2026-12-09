<?php

function utworz_tabele($co_dac, $tabela, $polaczenie) {
    $q1 = implode(", ", $co_dac);
    foreach ($co_dac as $e) {
        $ladna = ucfirst(strtolower(str_replace("_", " ", $e)));
        $q5[] = $ladna;
    }
    $q2 = implode("</th><th>", $q5);
    $sql = "SELECT $q1 FROM $tabela ORDER BY Tytul ASC";
    $result = mysqli_query($polaczenie, $sql);
    if(mysqli_num_rows($result) != 0) {
        echo("<table>");
        echo("<tr>");
        echo("<th>Nr</th>");
        echo("<th>$q2</th>");
        echo("</tr>\n");
        $licznik = 1;
        while($row = mysqli_fetch_assoc($result)) {
            $q3 = implode("</td><td>", $row);
            echo("<tr>");
            echo("<td>$licznik.</td>");
            echo("<td>$q3</td>");
            echo("</tr>\n");
            $licznik += 1;
        }
        echo("</table>");
    } else {
        echo("brak danych");
    }
}

?>