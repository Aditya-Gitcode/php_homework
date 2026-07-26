<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $name = $_POST['name'];
    $pos  = $_POST['position'];
    $sal  = $_POST['salary'];

    $sql = $conn->prepare('INSERT INTO employees (name, position, salary) VALUES (?, ?, ?)');
    $sql->bind_param('ssd', $name, $pos, $sal);

    if ($sql->execute()) {
        header('location: insert+retreive.php');
        exit();
    }
}

$result = $conn->query('SELECT * FROM employees');
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <title>Insert & Retrieve</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"/>
</head>

<body>
    <main class="container mt-4">

        <h4 class="mb-3">Insert Employee</h4>
        <form action="" method="POST" class="mb-4">
            <div class="mb-2">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="mb-2">
                <input type="text" name="position" class="form-control" placeholder="Position" required>
            </div>
            <div class="mb-2">
                <input type="text" name="salary" class="form-control" placeholder="Salary" required>
            </div>
            <button type="submit" class="btn btn-primary">Insert</button>
        </form>

        <!-- Table -->
        <h4 class="mb-3">Employee List</h4>
        <table class="table table-bordered table-striped table-hover text-center w-50">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['position'] ?></td>
                    <td><?= $row['salary'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>