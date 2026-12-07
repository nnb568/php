<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table style="border-collapse:collapse ;">
    <?php 
    $n = 1;
    do {
        echo "<td style='background-color: greenyellow; border: solid green; padding: 10px; ' >To jest kolumna numer $n</td>
";
    } while ($n++ <= 5);
    
    ?>
    </table>
</body>
</html>