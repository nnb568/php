<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $plusy = rand(0,10);
    
    ?>
    <blockquote>$plusy = <?= $plusy ?></blockquote>
    <blockquote><?php
    if ($plusy < 1 or $plusy > 9 ) {
        echo "wartość jest poza zakresem <1,9>";
    }
    else{
        for ($i=$plusy; $i >= 1 ; $i--) {
        echo( "+") ;
        # code...
    }
}?>
    </blockquote>
</body>
</html>