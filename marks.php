!<!DOCTYPE html>

<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="">
    </head>
    <body>
     <form action="marks.php" method="POST">
        <h1>Enter the number for each course:</h1>
        <label for="C">C:</label>
        <input type="number" name="C">
        <label for="C++">C++:</label>
        <input type="number" name="C++">
        <label for="Java">Java:</label>
        <input type="number" name="Java">
        <input type="submit" value ="Result" name="result">
     </form>
    </body>
</html>
<?php
    if(isset($_POST["result"])){
     $a = $_POST['C'];
     $b = $_POST['C++'];
     $c = $_POST['Java'];
     $d = ($a + $b + $c)/3;
     if($d>=80 && $d<= 100)
     {
        echo"Result: A+";
     }
     else if ($d>= 70&& $d<80)
     {
        echo "Result: A";
     }
     else if( $d>= 45&& $d< 70)
     {
        echo "Pass";
     }
     else{
        echo "Fail";
     }
}
?>