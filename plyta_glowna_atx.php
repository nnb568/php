<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $mag = "";
    $text = mb_str_split("Płyta główna ATX", 1);
    foreach ($text as $key => $i ) {
        if ( $i == "a" or $i == "A") 
            $mag = "style='color: magenta;'";
        else $mag = "";
        echo "<a $mag> $i</a>" ;

    }    
        
    
    ?>
</body>
</html>