<?php
require_once 'connect.php';
require 'function_ut.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,td,th {
            border: 2px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>

        <!-- NAJWIEKSZY LARP TO JEST! -->

    <?php
    utworz_tabele(["Tytul", "Kraj_produkcji"], "Filmy", $conn);
    ?>
</body>
</html>
<?php 
mysqli_close($conn);
?>