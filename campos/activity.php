<?php
    $a = 10;
    $b = 20;
    $c = 30;
    $d = 40;

    $add      = $a + $b;
    $sub      = $c - $b;
    $mul      = $a * $d;
    $div      = $d / $b;
    $total    = $add + $sub + $mul + $div;
    $average  = $total / 4;
   

    echo"The sum of 10 and 20 is". $add . "<br>";
    echo"The difference between 30 and 20 is" . $sub . "<br>";
    echo"The product of 10 and 40 is" . $mul . "<br>";
    echo"The division of 40 by 20 is" . $div . "<br>";
    echo"The total of all result is" . $total . "<br>";
    echo"The average of all results is" . $average . "<br>";

?>
