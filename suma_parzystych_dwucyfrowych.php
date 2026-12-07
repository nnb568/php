<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        p{
        color: cornflowerblue;
        font-family: Arial;
        font-size: large;
        text-shadow: 1px 1px blue  ;
        }
    </style>
</head>
<body>
    <p>
    <?php 
    for ($i=10;  $i < 100 ; $i++) {
        if ($i % 2 == 0 && $i > 0) {
            echo $i;
            echo"|";
            $sum += $i;
        }}

    ?>
    </p>
    <p>Suma powyższych liczb jest równa <?= $sum ?></p>
</body>
</html>