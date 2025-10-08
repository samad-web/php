<?php
$rate=15;
$hour=50;
$Weekly_pay=null;
if($hour<=0){
    echo "Get a job bro!";
}
else if($hour<=40){
    $Weekly_pay = $hour*$rate;
}
else if($hour>40){
    echo"worked over time";
    $Weekly_pay=((($hour-40)*1.5)+($hour*$rate));
}
echo"you made {$Weekly_pay}";
?>