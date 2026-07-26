<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==='POST') {
    $id=$_POST["id"];
    $sal=$_POST["salary"];

    $sql=$conn->prepare("update emp set salary = ? where id = ?");
    $sql->bind_param('di',$sal, $id);

    if ($sql->execute()) {
        echo "Data Updated";
    }
    else{
        echo "Data Not Updated";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="text-align:center">Update Data</h1>
    <form action="" method="POST">
        <div style="text-align:center">
           <div> Id:
            <input type="text" name="id">
</div>Salary:
            <input type="text" name="salary">
            <br>
            <div style="padding:10px"><button type="submit">Update</button>
        </div></div>
    </form>
</body>
</html>