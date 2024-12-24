<?php
function gjejnumrin($n){
      if (($n % 2)==0){
        return 'Ky numer eshte i plotpjestueshem me 2';
      }else{
        return 'ky numer nuk eshte i plotpjestueshem me 2';
      }
}


echo  gjejnumrin(200);

echo gjejnumrin(45);

?>