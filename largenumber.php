<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Highest_number</title>
</head>
<body>
    <form action="largenumber.php" method="post">
        <label for="x">First Number:</label>
        <input type="text" name="x"> <br><br>

        <label for="y">Second Number:</label>
        <input type="text" name="y">
        <br><br>
        <button>Enter</button>
    </form>
</body>
</html>
<?php
$a = $_POST["x"];
$b = $_POST["y"];
if($a > $b){
    echo"{$a} is larger.<br>";
}
else{
    echo"{$b} is larger.<br>";
}
$age = 20;
if($age>=18){
    echo"Enter<br>";
}
else{
    echo"You must be 18+.<br>";
}
?>