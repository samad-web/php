<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="math.php" method="post">
        <label>x</label>
        <input type="text" name="x">
        <label>y</label>
        <input type="text" name="y">
        <label>z</label>
        <input type="text" name="z">
        <input type="submit" value="total">
    </form>
</body>
</html>
<?php
 $x = $_POST["x"];
 $y = $_POST["y"];
 $z = $_POST["z"];
$total = null;
// $total = round($x)
// $total = floor($x)
// $total = ceil($x)
//$total= rand(1,100);
//$total = pi()
//$total=min($x,$y,$z);
// $total=max($x,$y,$z);
//$total = abs($x);
// $total = sqrt($x);  
// $total = pow($x,$y);   
// $total = pi($x);
 echo $total;
?>