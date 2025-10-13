<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="coin_flip.php" method = "post">
        <label for="inp">Enter your choice:</label>
            <input type="text"name="choice">
            <input type="submit" value="Enter">
    </form>
</body>
</html>
<?php
$num = rand(0,1);
$val=$_POST["choice"];
    if($num<=0.5){
        $head = "head";
        
    }
    else{
        $tail = "tails";
        
    }
$head=null;
$tail=null;
    if($head===$val){
        echo "you have choosen the {$val} and won";
    }
    elseif($tail === $val){
        echo "you have choose the {$val} and won";
    }
    else{
        echo "you loose";
    }
?>