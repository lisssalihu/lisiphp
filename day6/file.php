<?php

//krijo nje fille me emrin ds.txt
//nese file nuk eksziston kjo e krijon prej fillimit
//if the file exsist it will be truncated
// $my_file = fopen("ds.txt", "w");


// $teksti = "ky eshte teksti qe do te shkruhet ne file";
// fwrite($my_file, $teksti);

// fclose($my_file);


$my_file = fopen("ds.txt", "r");

while(!feof_fille({$my_file)){
    echo fgets ($my_file) . "<br>";
}

fclose($my_file);
?>