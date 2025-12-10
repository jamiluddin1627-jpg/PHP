<?php
function addition($x, $y) 
{   
    $z = $x + $y;
    echo "Addition: ". $z. "<br>";
}
addition(3, 5);
addition(9, 6);
addition(10, 11);
function subtract($a, $b)
{
    $c = $a - $b;
     echo "Subtract: ". $c. "<br>";
}
subtract(4, 5);
subtract(8, 5);
subtract(20, 45);
function area($x, $y) 
{
    $circle = 3.1416 * $x * $x;
    echo"Area of circle: " . $circle. "<br>";
    $rect = $x * $y;
    echo"Area of rectangle: " . $rect. "<br>"; 
    $triangle = 0.5 * $x * $y;
    echo"Area of triangle: " . $triangle. "<br>";
}
area(2, 3);
area(2, 4);
function fact($n)
{
    if($n<=1)
    {
        return 1;
    }
    else{
        return $n * fact($n-1);
    }
}
$factorial = fact(5);
echo"Factorial of 5:". $factorial. "<br>";
function fibonacci($n){
    if($n == 0){
        return 0;
    }
    else if($n == 1){
        return 1;
    }
    else{
        return fibonacci($n - 1) + fibonacci($n - 2);
    }
}
$n = 10;
echo "Fibonacci series: ";
for($i = 0; $i <$n ; $i++){
    echo fibonacci($i). " " ;
}
echo"<br>";
function number($num){
    $rnum = 0;
    while($num > 0){
      $rem = $num % 10;
      $rnum = ($rnum * 10) + $rem;
      $num =(int) ($num/10);
    }
  echo"Reverse number: ".$rnum."<br>";
}
number(123);
function perfect($num){
    $add = 0;
    for($i = 1; $i <$num; $i++)
    {
        if($num % $i == 0){
            $add = $add + $i;
        }
    }
    echo"Test Number: ".$add."<br>";
    if($add == $num)
    {
        echo "Pefect Number";
    }
    else
    {
        echo "Not Perfect Number";
    }
}
perfect(6);
function PizzaCut($n)
{
    if($n == 1)
    {
        return 2;
    }
    else{

        return PizzaCut($n-1)+$n;

    }
}
echo "<br>Number of cut:".PizzaCut($n);
PizzaCut(3);
function max($a, $b, $c)
{
    if($a>=$b && $a>=$c)
    {
        echo"<br>Maximum Number is".$a;
    }
    else if($b>=$a && $b>=$c)
    {
        echo"<br>Maximum Number is".$b;
    }
    else
    {
        echo"<br>Maximum Number is".$c;
    }
}
max(7, 9, 5);
?>
