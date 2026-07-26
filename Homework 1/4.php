<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET">
        Username:
        <input type="text" name="name">
        <br>
        Password:
        <input type="password" name="password">
        <br>
        Terms and Condition:
        <input type="checkbox" name="agree" value="no">
        <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"]==='GET') {
    $name=$_GET["name"];
    $pass=$_GET["password"];
    $a=isset($_GET["agree"])? "Agreed" : "Not Agreed";

    echo "Welcome, $name. You have $a to the terms and conditions";

}

?>