<?php
include 'db.php';

$id     = $_GET["id"];
$fetch  = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$fetch->bind_param("i", $id);
$fetch->execute();
$result = $fetch->get_result();
$row    = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name        = $_POST["project_name"];
    $description = $_POST["project_description"];
    $status      = $_POST["status"];
    $start_date  = $_POST["start_date"];
    $end_date    = $_POST["end_date"];

    $sql = $conn->prepare("UPDATE projects SET project_name=?, project_description=?, status=?, start_date=?, end_date=? WHERE id=?");
    $sql->bind_param("sssssi", $name, $description, $status, $start_date, $end_date, $id);

    if ($sql->execute()) {
        header("location: read.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card mx-auto shadow" style="max-width:500px">
        <div class="card-header bg-warning fw-bold">
            ✏️ Update Project
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Project Name</label>
                    <input type="text" name="project_name"
                        class="form-control"
                        value="<?= $row['project_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="project_description"
                        class="form-control" rows="3"><?= $row['project_description'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="pending"     <?= $row['status']==='pending'?'selected':'' ?>>Pending</option>
                        <option value="in-progress" <?= $row['status']==='in-progress'?'selected':'' ?>>In-Progress</option>
                        <option value="completed"   <?= $row['status']==='completed'?'selected':'' ?>>Completed</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date"
                        class="form-control"
                        value="<?= $row['start_date'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date"
                        class="form-control"
                        value="<?= $row['end_date'] ?>">
                </div>
                <button type="submit" class="btn btn-warning w-100">Update Project</button>
                <a href="projects.php" class="btn btn-secondary w-100 mt-2">Back</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>