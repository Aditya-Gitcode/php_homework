<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==='POST') {
    $id=$_POST["id"];

    $sql=$conn->prepare("delete from emp where id=?");
    $sql->bind_param('i',$id);

    if ($sql->execute()) {
        echo "Data Deleted";
    }
    else{
        echo "Data Not Deleted";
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
    <h1 style="text-align:center">Delete Data</h1>
    <form action="" method="POST">
        <div style="text-align:center">
           <div> Id:
            <input type="text" name="id">
            </div><br>
            <div style="padding:10px"><button type="submit">Delete</button>
        </div></div>
    </form>
</body>
</html>