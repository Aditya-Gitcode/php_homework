<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = $_POST["fullname"];
    $email    = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    $check = $conn->prepare("SELECT * FROM project_managers WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username already exists!'); window.location='project_register.php';</script>";
    } else {
        $sql = $conn->prepare("INSERT INTO project_managers (fullname, email, username, password) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssss", $fullname, $email, $username, $password);

        if ($sql->execute()) {
            header("location: project_login.php");
            exit();
        } else {
            echo "Registration failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width:450px">
        <div class="card-header bg-primary text-white text-center fw-bold fs-5">
             Project Manager Registration
        </div>
        <div class="card-body">
            <form action="project_registration.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname"
                        class="form-control" placeholder="Enter full name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control" placeholder="Enter email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        class="form-control" placeholder="Enter username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
                <a href="project_login.php" class="btn btn-secondary w-100 mt-2">
                    Already have account? Login
                </a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>