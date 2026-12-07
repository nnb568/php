<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
        <legend>Liczby nieparzyste od 50 do 150 podzielne przez 3</legend>
    <?php 
    for ($i=50;  $i <= 150 ; $i++) {
        if ($i % 2 != 0 && $i % 3 == 0) {
            echo $i;
            echo"|";
            $sum += $i;
        }}
    echo "Suma powyższych liczb jest równa $sum"

    ?>
    </fieldset>
</body>
</html>