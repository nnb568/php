<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            border-collapse: collapse;
        }
        #a{
            color: red;
            background-color: yellow;
        }
        td{
            border: 1px dotted green;
            font-family: Verdana;
            font-size: 12px;
            padding: 5px;
        }
    </style>
</head>
<body>
    <table>

    <?php
    $styl = ""; 
    for ($a = 0; $a < 10; $a++) {
    echo"<tr>";
    for ($b=0; $b < 10; $b++) {
        if ($b - $a == 3 or $a - $b == 3) {
            $styl = "id='a'";
            
    }else $styl = "";
    
       echo "<td $styl >$a|$b </td>" ;
        
       }
    echo"</tr>";
    }
    
    ?>
    </table>
</body>
</html>