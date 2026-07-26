<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        User's Full Name:
        <input type="text" name="name">
        <br>
        User's Phone Number:
        <input type="text" name="number">
        <br>
        User's Preferred Car Brand:
        <select name="brand" id="">
        <option value="Toyota">Toyota</option>
        <option value="Ford">Ford</option>
        <option value="Tesla">Tesla</option>
        </select>
        <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"]==='POST') {
    $name=$_POST["name"];
    $number=$_POST["number"];
    $brand=$_POST["brand"];

    echo "Hello, $name. Your phone number is $number and your preferred car brand is $brand.";

}

?>