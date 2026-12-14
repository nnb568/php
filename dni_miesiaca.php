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
        td{
            border: solid 2px black;
            padding: 20px;
        }
    </style>
</head>
<body>
<?php 
$days = date("t")


 ?>
<table>
    <caption><?= $days ?></caption>
            <?php 
        $diff = abs(28 - $days) ; 
        for ($i = 1; $i <= $days; $i++) { 
            if ($i-1 %7 == 0  )
                echo "<tr>";
            echo "<td>"; echo $i; echo"</td>";
            if ($i%7 == 0){
                echo "</tr>";
            }
        }
        
    
        ?>
</table>

</body>
</html>