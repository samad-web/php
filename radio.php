<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="radio.php" method="post">
    <input type="radio" name="Transport" value="Train">Train<br>
    <input type="radio" name="Transport" value="Car">Car<br>
    <input type="radio" name="Transport" value="bike">bike<br>
    <input type="radio" name="Transport" value="aeroplane">aeroplane<br>
    <input type="radio" name="Transport" value="ship">ship<br>
    <input type="submit" name="Confirm" value="Confirm ">
    </form>
</body>
</html>
<?php
if(isset($_POST["Confirm"])){
$val=$_POST["Transport"];
echo "The User has choosed the {$val}";
}
switch($val){
    case("Train"):
        echo"The user has chosen Train";
        break;
    case("aeroplane"):
        echo"The user has chosen aeroplane";
        break;
    case("bike"):
        echo"The user has chosen bike";
        break;
    case("Car"):
        echo"The user has chosen Car";
        break;
    case("ship"):
        echo"The user has chosen Ship";
        break;

    default:
        echo"Not choosen any";
}
?>