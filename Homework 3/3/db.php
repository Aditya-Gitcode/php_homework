<?php
$servername="localhost";
$username="root";
$password="";
$db_name="employee_db";

$conn= new mysqli($servername,$username, $password, $db_name);
if (! $conn) {
    echo "Not Connected";
}
?>