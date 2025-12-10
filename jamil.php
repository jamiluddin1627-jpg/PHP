<?php
  $day = 12;
  $month = "sep";
  $year = 2000;
  echo"Jamil Uddin was born on {$day}{$month}, {$year}";
  $x = 0;
  $y = 0;
  $z = 5;
  for($x = 0; $x<$z; $x++){
    for($y = 0; $y<$x; $y++){
      echo"* ";
    }
    echo"<br>";
  }
?>