<?php

$x = 4;
$y = 5;

function sum(){
    global $x,$y;
    $y= $x+$y;

}

sum();
echo" $y";

?>