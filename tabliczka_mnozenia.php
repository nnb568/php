<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
        <?php
        $a = 0;
        $b = 0; 
        for ($i=1; $i < 122; $i++) { 
            $value = ($i == 1) ? "X" : $i-1;
            $style = ($i <12 && $i>2 or ($value != "X" && $value % 11 == 0 )) ? "background-color: burlywood;" : "" ;

            $value = ($value != "X" && $value % 11 == 0 ) ? substr($value, 1) : $value;
            ##if ($i < 12) ;
            $a = ($i <12 && $i>2 ) ? $i : $a ;
            $b = ($value != "X" && $value % 11 == 0 ) ? intval(substr($value, 1)) : $b;
            $value = ($i != 1 && $i != $a && $i != $b) ? $a * $b : $value;
            echo "<td style='$style'>$value</td>";
            if ($i % 11 == 0 ) echo "</tr><tr>";
            
        }
        ?>
    </table>
</body>
</html>