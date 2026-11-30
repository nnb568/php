<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            font-size: 20px;
        }
    </style>
</head>
<body>
    <?php
    $rand_num = rand(1,30);
    ?>
    <p>Liczba <?= $rand_num?> jest podzielna przez:</p>
    <ul>
    <?php
    if ($rand_num%2 == 0) 
       echo "<li>dwa</li>";
    if ($rand_num%3 == 0) 
       echo "<li>trzy</li>";
    if ($rand_num%4 == 0) 
       echo "<li>cztery</li>";
    if ($rand_num%5 == 0) 
       echo "<li>pięć</li>";
    if ($rand_num%6 == 0);
       echo "<li>sześć</li>";
    if ($rand_num%7 == 0) 
       echo "<li>siedem</li>";
    if ($rand_num%8 == 0) 
       echo "<li>osiem</li>";
    if ($rand_num%9 == 0) 
       echo "<li>dziewięć</li>";
    
    
    
    ?>

    </ul>
</body>
</html>