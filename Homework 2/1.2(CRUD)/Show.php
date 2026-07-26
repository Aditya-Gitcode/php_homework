<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==='POST') {
    $id=$_POST["id"];
    $name=$_POST["name"];
    $job_title=$_POST["job"];
    $sal=$_POST["salary"];
    
    $result=$conn->query("select * from emp");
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
    <table>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Job Title</th>
            <th>Salary</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){?>
        <tr>
            <td><?php echo $row["id"];?></td>
            <td><?php echo $row["name"]?></td>
            <td><?php echo $row["job"]?></td>
            <td><?php echo $row["salary"]?></td>
        </tr>
        <?php }?>
    </table>
</body>
</html>