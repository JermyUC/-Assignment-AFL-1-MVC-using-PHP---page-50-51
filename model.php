<?php
class Database {
    private static $host = "localhost";
    private static $db_name = "student_ukm";
    private static $username = "root"; 
    private static $password = "";
    public static $conn;

    public static function connect() {
        if (!self::$conn) {
            self::$conn = new mysqli(self::$host, self::$username, self::$password, self::$db_name);
            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}

class Student {
    public static function getAll() {
        $conn = Database::connect();
        return $conn->query("SELECT * FROM students");
    }

    public static function add($name, $nim, $phone) {
        $conn = Database::connect();
        $stmt = $conn->prepare("INSERT INTO students (name, nim, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $nim, $phone);
        return $stmt->execute();
    }

    public static function delete($id) {
        $conn = Database::connect();
        return $conn->query("DELETE FROM students WHERE id=$id");
    }
}

class UKM {
    public static function getAll() {
        $conn = Database::connect();
        return $conn->query("SELECT * FROM ukm");
    }

    public static function add($name, $desc, $contact) {
        $conn = Database::connect();
        $stmt = $conn->prepare("INSERT INTO ukm (name, description, contact) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $desc, $contact);
        return $stmt->execute();
    }

    public static function delete($id) {
        $conn = Database::connect();
        return $conn->query("DELETE FROM ukm WHERE id=$id");
    }
}

class StudentUKM {
    public static function getAll() {
        $conn = Database::connect();
        $sql = "SELECT su.id, s.name AS student_name, s.nim, u.name AS ukm_name 
                FROM student_ukm su 
                JOIN students s ON su.student_id = s.id 
                JOIN ukm u ON su.ukm_id = u.id";
        return $conn->query($sql);
    }

    public static function add($student_id, $ukm_id) {
        $conn = Database::connect();
        $stmt = $conn->prepare("INSERT INTO student_ukm (student_id, ukm_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $student_id, $ukm_id);
        return $stmt->execute();
    }

    public static function delete($id) {
        $conn = Database::connect();
        return $conn->query("DELETE FROM student_ukm WHERE id=$id");
    }
}
?>
