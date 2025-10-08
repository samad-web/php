<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="circle.php" method="post">
        <label for="rad">Radius:</label>
        <input type="text" name="Radius">
        <input type="submit" value="Calculate">
    </form>
</body>
</html>
<?php
$radius=$_POST["Radius"];
$area=pi()*pow($radius,2);
$area = round($area,2);
echo "the area is $area<br>";
$circum = (2*pi()*$radius);
$circum= round($circum,2);
echo "The Circumference is $circum<br>";
$volume = (4/3*pi()*pow($radius,3));
$volume = round($volume,2);
echo "The volume of the sphere with {$radius} is {$volume} ";

?>