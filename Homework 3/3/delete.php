<?php
include 'db.php';

$id  = $_GET["id"];
$sql = $conn->prepare("DELETE FROM projects WHERE id = ?");
$sql->bind_param("i", $id);

if ($sql->execute()) {
    header("location: read.php");
}
?>