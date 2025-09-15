<?php
include("model.php");
$students = Student::getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>Students</h1>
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
                <th>NIM</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1;
        while ($row = $students->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td>
                    <a href="controller.php?delete_student=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <tr>
               
            </tr>
        <?php }
        
        ?>
        <php>
         <th><a href="view_addstudent.php" class="btn btn-success mb-3">+ Add Student</a></th>
        </php>
        </tbody>
    </table>
</div>
</body>
</html>
