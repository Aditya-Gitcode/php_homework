<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white fw-bold">
            Project Management Dashboard
        </div>
        <div class="card-body">

            <h4>Welcome, <?= $_SESSION["username"] ?>!</h4>
            <p>You are logged in as Project Manager.</p>
            <hr>

            <h5>Current Projects</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item">Project Alpha — In Progress</li>
                <li class="list-group-item">Project Beta — Pending</li>
                <li class="list-group-item">Project Gamma — Completed</li>
            </ul>

            <h5>Current Tasks</h5>
            <ul class="list-group mb-4">
                <li class="list-group-item">Design Database Schema</li>
                <li class="list-group-item">Build Login System</li>
                <li class="list-group-item">Create Dashboard UI</li>
            </ul>

            <!-- Logout -->
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>
</body>
</html>