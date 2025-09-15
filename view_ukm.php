<?php
include("model.php");
$ukms = UKM::getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UKM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>UKM</h1>

    <div class="mb-3">
        <a href="view_students.php" class="btn btn-secondary">Students</a>
        <a href="view_ukm.php" class="btn btn-secondary">UKM</a>
        <a href="view_ukmstudents.php" class="btn btn-secondary">UKM-Students</a>
    </div>

        <table class="table">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Description</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=$ukms->fetch_assoc()){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= $row['contact'] ?></td>
                <td><a href="controller.php?delete_ukm=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <form method="POST" action="controller.php" class="mb-3">
        <input type="text" name="name" placeholder="UKM Name" class="form-control mb-2" required>
        <input type="text" name="description" placeholder="Description" class="form-control mb-2">
        <input type="text" name="contact" placeholder="Contact" class="form-control mb-2">
        <button type="submit" name="add_ukm" class="btn btn-primary">Add UKM</button>
    </form>
</div>
</body>
</html>
