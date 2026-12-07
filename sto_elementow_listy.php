<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ol>
    <?php 
    for ($i = 1; $i <= 100; $i++) {
        ?> <li type="I" style="margin-left: 40px;">To jest <?= $i ?>. element listy </li><?php
    }
    ?>
    </ol>
</body>
</html>