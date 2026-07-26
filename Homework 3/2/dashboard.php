<?php
session_start();

// If not logged in redirect to login
if (!isset($_SESSION["username"])) {
    header("location: project_login.php");
    exit();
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

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">📊 Project Management System</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white fw-bold">
            👋 Hello, <?= $_SESSION["fullname"] ?>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm">🚪 Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Greeting -->
    <div class="alert alert-success fw-bold">
        Welcome back, <?= $_SESSION["fullname"] ?>!
        You are logged in as Project Manager.
    </div>

    <!-- Current Projects -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">
            📋 Current Projects
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Project Name</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Project Alpha</td>
                        <td>Aug 2026</td>
                        <td><span class="badge bg-warning">In Progress</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Project Beta</td>
                        <td>Sep 2026</td>
                        <td><span class="badge bg-danger">Pending</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Project Gamma</td>
                        <td>Jul 2026</td>
                        <td><span class="badge bg-success">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Current Tasks -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">
            ✅ Current Tasks
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Task</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Design Database Schema</td>
                        <td><?= $_SESSION["fullname"] ?></td>
                        <td><span class="badge bg-success">Done</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Build Login System</td>
                        <td><?= $_SESSION["fullname"] ?></td>
                        <td><span class="badge bg-success">Done</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Create Dashboard UI</td>
                        <td><?= $_SESSION["fullname"] ?></td>
                        <td><span class="badge bg-warning">In Progress</span></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>API Integration</td>
                        <td><?= $_SESSION["fullname"] ?></td>
                        <td><span class="badge bg-danger">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>