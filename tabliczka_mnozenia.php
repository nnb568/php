<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            border-collapse: collapse;
            border: solid 1px black;
            font-family: Verdana;
            font-size: large;
        }
        td{
            border: dashed 1px black;
            padding: 5px;
        }
    </style>
</head>
<body>
    <table>
        <tr>
        <?php
        $a = 0;
        $b = 0; 
        for ($i=1; $i < 122; $i++) { 
            $value = ($i == 1) ? "X" : $i-1;
            $style = ($i == 1 or $i <12 && $i>1 or ($i != 1 && $value % 11 == 0 )) ? "background-color: burlywood; font-weight: bold;" : "background-color: beige;text-align: center;" ;
           # $value = ($i <12 && $i>2) ? $value : $value;
            $a = ($i % 11 != 1) ? (($i - 1) % 11) : $a;
            $b = ($value != "X" && $value % 11 == 0 ) ? $value / 11 : $b;
            $value = ($value != "X" && $i % 11 == 1 ) ? $b : $value;
            $style2 = ($a == $b && $i != 1 &&  $i % 11 != 1  ) ? "background-color: bisque;" : "";
            $value = ( $i % 11 != 1 && $i >12 ) ? $a * $b : $value;
            echo "<td style='$style $style2'>$value</td>";
            if ($i % 11 == 0 ) echo "</tr><tr>";
            print_r("a: $a b: $b value: $value i: $i<br>");
        }
        ?>
    </table>
</body>
</html>