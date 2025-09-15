<?php
include("model.php");
$relations = StudentUKM::getAll();
$students = Student::getAll();
$ukms = UKM::getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UKM-Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>UKM-Students</h1>

    <div class="mb-3">
        <a href="view_students.php" class="btn btn-secondary">Students</a>
        <a href="view_ukm.php" class="btn btn-secondary">UKM</a>
        <a href="view_ukmstudents.php" class="btn btn-secondary">UKM-Students</a>
    </div>

        <table class="table">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Student</th>
                <th>NIM</th>
                <th>UKM</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=$relations->fetch_assoc()){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['student_name'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td><?= $row['ukm_name'] ?></td>
                <td><a href="controller.php?delete_relation=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

<form method="POST" action="controller.php" class="mb-3 w-50 mx-auto">
    <div class="form-group d-flex align-items-center">
        <label class="mr-3" style="width:80px;">Student</label>
        <select name="student_id" class="form-control">
            <?php while($s = $students->fetch_assoc()){ ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['nim'] ?>)</option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group d-flex align-items-center">
        <label class="mr-3" style="width:80px;">UKM</label>
        <select name="ukm_id" class="form-control">
            <?php while($u = $ukms->fetch_assoc()){ ?>
                <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="text-center">
        <button type="submit" name="add_relation" class="btn btn-primary btn-sm px-4">Save</button>
    </div>
</form>


</div>
</body>
</html>
