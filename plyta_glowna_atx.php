<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>
    <?php 
    $mag = "";
#    $x = 0;
#    $a = "";
    $text = mb_str_split("Płyta główna ATX", 1);
    foreach ($text as $key => $i ) {
        if ( $i == "a" or $i == "A") 
            $mag = "style='color: magenta;'";
#        else if ( $x == 5)
#            echo " ";
#        else if ( $x == 10)
#            echo " ";

        else $mag = "";
#        $a += $i;
        echo "<span $mag>$i</span>" ;
#        $x+= 1;
    }    
        
    
    ?>
    </h3>
</body>
</html>