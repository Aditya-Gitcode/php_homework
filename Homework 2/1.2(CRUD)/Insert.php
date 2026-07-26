<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==='POST') {
    $id=$_POST["id"];
    $name=$_POST["name"];
    $job_title=$_POST["job"];
    $sal=$_POST["salary"];

    $sql=$conn->prepare("insert into emp values(?,?,?,?)");
    $sql->bind_param('issd',$id, $name, $job_title, $sal);

    if ($sql->execute()) {
        echo "Data Inserted";
    }
    else{
        echo "Data Not Inserted";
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
    <h1 style="text-align:center">Insert Data</h1>
    <form action="" method="POST">
        <div style="text-align:center">
           <div> Id:
            <input type="text" name="id">
            </div><br><div> Name:
            <input type="text" name="name">
            </div><br>
            <div>Job Title:
            <input type="text" name="job">
           </div> <br>
            <div>Salary:
            <input type="text" name="salary">
            <br>
            <div style="padding:10px"><button type="submit">Insert</button>
        </div></div>
    </form>
</body>
</html>