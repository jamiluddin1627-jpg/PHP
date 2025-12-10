<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HourRate Calculate</title>
</head>
<body>
    <form action="rate.php" method="post">
    <label for="hore">Hour: </label>
    <input type="text" name = 'hour'>
    <button>Submit</button>
    </form>
</body>
</html>
<?php
    $hours = $_POST['hour'];
    $rate = 15;
    $weekly_pay = null;
    if( $hours<=40){
    $weekly_pay =  $hours * $rate ;
    echo"You made \${$weekly_pay} this week.";
    }
    else if($hours == 0){
         echo" Weekly pay $0";
    }
    else{
         $weekly_pay = 40 * $rate + (($hours - 40) * ($rate * 1.5));
         echo"You made \${$weekly_pay} this week.";
    }
?>