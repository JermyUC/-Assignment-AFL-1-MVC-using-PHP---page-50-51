<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>Add Student</h1>
    <form method="POST" action="controller.php">
        <div class="form-group">
            <label>Student's Name</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="form-group">
            <label>NIM</label>
            <input type="text" class="form-control" name="nim" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" class="form-control" name="phone">
        </div>
        <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
    </form>
</div>
</body>
</html>
