<?php
$name = "KWIZERA SUGIRA Alphonse";
$age = 20;
$date = date("Y-m-d");
$donePHPBefore = true;
 echo $name . "\n";
  var_dump($age);
 echo $date . "\n";
 echo $donePHPBefore;
 echo "\n";
 for($i=1; $i<=10; $i++){
    echo "$i,";
 }
 echo "\n";
 $num = 5;
 while($num >= 0){
    echo "$num,";
    $num--;
 }
  echo "\n";
 $numbers = [1,2,3,4,5,6,7,8,9];
 foreach($numbers as $number){
    echo "$number";
 }
  echo "\n";
  function addProduct($name, $price, $quantity){
    return "$name  = $" . ($price * $quantity);
  }
  echo addProduct("phone", 20, 3);
   echo "\n";
   function isInStock($quantity){
    return $quantity > 0 ? "true" : "false";
   }
   echo isInStock(5);
   echo "\n";
?>