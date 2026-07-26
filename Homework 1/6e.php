<?php
$car_desc = "   BMW 3 Series is a Luxury Sports Sedan   ";

// strlen
echo "<b>strlen():</b> " . strlen(trim($car_desc)) . " characters<br>";

// strtolower
echo "<b>strtolower():</b> " . strtolower($car_desc) . "<br>";

// strtoupper
echo "<b>strtoupper():</b> " . strtoupper($car_desc) . "<br>";

// trim
echo "<b>trim():</b> '" . trim($car_desc) . "'<br>";

// substr
$model = "Toyota Fortuner 2024";
echo "<b>substr():</b> " . substr($model, 7, 8) . "<br>";
?>