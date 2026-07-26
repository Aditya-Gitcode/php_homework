<?php
include 'db.php';
$result = $conn->query("SELECT * FROM projects");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold"> Project List</h4>
        <a href="create_project.php" class="btn btn-success">Add Project</a>
    </div>

    <!-- Success Message -->
    <?php if (isset($_GET["msg"])) { ?>
        <div class="alert alert-success"><?= $_GET["msg"] ?></div>
    <?php } ?>

    <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Project Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td><?= $row["project_name"] ?></td>
                <td><?= $row["project_description"] ?></td>
                <td>
                    <?php
                    $status = $row["status"];
                    $badge  = "secondary";
                    if ($status === "pending")     $badge = "danger";
                    if ($status === "in-progress") $badge = "warning";
                    if ($status === "completed")   $badge = "success";
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= $status ?></span>
                </td>
                <td><?= $row["start_date"] ?></td>
                <td><?= $row["end_date"] ?></td>
                <td>
                    <a href="update_project.php?id=<?= $row['id'] ?>"
                        class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="delete_project.php?id=<?= $row['id'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this project?')">🗑️ Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>