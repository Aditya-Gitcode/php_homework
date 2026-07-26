<?php
$description = "The Toyota Fortuner is a powerful SUV by Toyota";

$position = strpos($description, "Toyota");
echo "First 'Toyota' found at position: " . $position . "<br>";

$position2 = strpos($description, "SUV");
echo "'SUV' found at position: " . $position2 . "<br>";

if (strpos($description, "BMW") !== false) {
    echo "BMW found!<br>";
} else {
    echo "BMW NOT found in description<br><br>";
}
?>