<?php
include("model.php");

// === STUDENTS ===
if (isset($_POST['add_student'])) {
    Student::add($_POST['name'], $_POST['nim'], $_POST['phone']);
    header("Location: view_students.php");
}

// delete student
if (isset($_GET['delete_student'])) {
    Student::delete($_GET['delete_student']);
    header("Location: view_students.php");
}

// === UKM ===
if (isset($_POST['add_ukm'])) {
    UKM::add($_POST['name'], $_POST['description'], $_POST['contact']);
    header("Location: view_ukm.php");
}

// delete ukm
if (isset($_GET['delete_ukm'])) {
    UKM::delete($_GET['delete_ukm']);
    header("Location: view_ukm.php");
}

// === RELATIONSHIP (Student - UKM) ===
if (isset($_POST['add_relation'])) {
    StudentUKM::add($_POST['student_id'], $_POST['ukm_id']);
    header("Location: view_ukmstudents.php");
}

if (isset($_GET['delete_relation'])) {
    StudentUKM::delete($_GET['delete_relation']);
    header("Location: view_ukmstudents.php");
}
?>
