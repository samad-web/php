<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="Checkbox.php" mehtod="post">
        <input type="checkbox" name="Biriyani" value="Biriyani">Biriyani<br>
        <input type="checkbox" name="Chicken rice" value="Chicken rice">Chicken rice<br>
        <input type="checkbox" name="Beef Biriyani" value="Beef Biriyani">Beef Biriyani<br>
        <input type="checkbox" name="Mutton" value="Mutton">Mutton<br>
        <input type="submit" name="Confirm" value="Confirm">
    </form>
</body>
</html>
<?php
if(isset($_POST["Confirm"])){
    if(isset($_POST["Biriyani"])){
      echo   "You like biriyani<br>";
    }
    if(isset($_POST["Chicken rice"])){
      echo   "You like Chicken rice<br>";
    }
    if(isset($_POST["Beef Biriyani"])){
      echo   "You like Beef Biriyan<br>";
    }
    if(isset($_POST["Mutton"])){
      echo   "You like Mutton<br>";
    }
    else{
        echo"Choose something my g";
    }
}

?>