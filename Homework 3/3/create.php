<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name        = $_POST["project_name"];
    $description = $_POST["project_description"];
    $status      = $_POST["status"];
    $start_date  = $_POST["start_date"];
    $end_date    = $_POST["end_date"];

    $sql = $conn->prepare("INSERT INTO projects (project_name, project_description, status, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
    $sql->bind_param("sssss", $name, $description, $status, $start_date, $end_date);

    if ($sql->execute()) {
        header("location: read.php");
    } 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card mx-auto shadow" style="max-width:500px">
        <div class="card-header bg-success text-white fw-bold">
            Add New Project
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Project Name</label>
                    <input type="text" name="project_name"
                        class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="project_description"
                        class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="in-progress">In-Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <button type="submit" class="btn btn-success w-100">Add Project</button>
                <a href="projects.php" class="btn btn-secondary w-100 mt-2">Back</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>