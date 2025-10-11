<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="Associative_array.php" method="post">
        <label for="capital">Enter the state:</label>
        <input type="text" name="States">
        <input type="submit" value="Search">
    </form>
</body>
</html>

<?php
$States = array("Tamil Nadu"=>"Chennai","Kerala"=>"Trivandrum","Andra"=>"Hyderabad");
// foreach($States as $key => $value){
//     echo "{$key}={$value}<br>";
// }
    $state=$States[$_POST["States"]];
    echo $state;





?>