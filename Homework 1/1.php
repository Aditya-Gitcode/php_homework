<?php
    $car= array(
        "Toyota" => "Fortuner",
        "Honda" => "City",
        "Hyundai" => "Creta",
        "Mahindra" => "Scorpio N",
        "Tata" => "Harrier"
    );
    foreach($car as $cars =>$brand){
        echo "The name of the car is $cars and the model is $brand.<br>";
    }
?>