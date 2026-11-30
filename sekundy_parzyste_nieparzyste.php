<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $sekunda = date("s");
    $czas = date("H:i:s");
    if ($sekunda%2 == 0) 
        $color = "red";
    else 
        $color = "blue";    
    ?>
    <p style="font-size: 220px; font-weight: bold; text-align: center; color: <?=$color?>; border: 20px solid <?=$color?>;"><?= $czas?> </p>
</body>
</html>