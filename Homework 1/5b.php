<?php

$car=array(
        "Toyota" => "8L",
        "Honda" => "6L",
        "Hyundai" => "3L",
        "Mahindra" => "9L",
        "Tata" => "2L"
);
foreach($car as $cars => $price){
    echo "This is my car $cars and its price is $price<br>";
}
?>