<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
$miesiac= rand(1,15);?>
<h1 style="text-align: center; border-top: 4px dotted red; border-bottom: 4px dotted red;"><?=$miesiac?></h1>    
<h3 style="text-align: center; border-top: 2px dashed pink; border-bottom: 2px dashed pink; font-style: italic ; "> 
<?php 
switch ($miesiac) {
    case 1: 
    case 2: 
    case 3:
        echo "I";
        break;
    case 4:
    case 5:
    case 6:
        echo "II";
        break;
    case 7:
    case 8:
    case 9:
        echo "III";
        break;
    case 10:
    case 11:
    case 12:
        echo "IV";
        break; 
    default:
    echo"Błędny numer miesiąca";}?>   
kwartał</h3>
</body>
</html>