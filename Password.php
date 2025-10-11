<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <form action="Password.php"  method="post">
    <label for="pass">username:</label>
    <input type="text"name="Username"><br>
    <label for="pass">Password:</label>
    <input type="text"name="password"><br>
    <input type="submit" value="Sign_up" >
    </form>
    </div>
</body>
</html>
<?php
$us=$_POST["Username"];
$ps=$_POST["password"];
if(empty($us)){
    echo "Enter username";
}
else{
    echo "Hello {$us} Welcome!";
}
?>