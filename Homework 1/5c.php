<?php
//push
$array=[1,2,3,4,5];
array_push($array, 6);
print_r($array);

//pop
$array=[1,2,3,4,5];
array_pop($array);
print_r($array);

//merge
$array1=[1,2,3,4,5];
$array2=[6,7,8,9,10];
$merged= array_merge($array1, $array2);
print_r($merged);

//slice
$array=[1,2,3,4,5];
$sliced=array_slice($array,2,4);
print_r($sliced);

//keys
$array=[1,2,3,4,5];
$keys=array_keys($array);
print_r($keys);

?>