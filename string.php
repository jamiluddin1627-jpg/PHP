<?php
    $B = "BGC TRUST UNIVERSITY BANGLADESH";
    echo "The lenght of string {$B} is: ",strlen($B),"<br>";
    echo "Word count: ",str_word_count($B),"<br>";
    echo "Position of TRUST: ", strpos($B, "TRUST"),"<br>";
    echo "Replacement: ", str_replace("TRUST", "DON'T TRUST", $B)."<br>";
    echo "Revers: ",strrev($B),"<br>";
?>