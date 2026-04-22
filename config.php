<?php
class Database
{
    private string $host = "localhost";
    private string $dbName = "attendance_db";
    private string $username = "root";
    private string $password = "";
    private ?PDO $conn = null;

    public function connect(): PDO
    {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }

        return $this->conn;
    }
}

class AttendanceSystem
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function addStudent(string $name, string $course, string $year): bool
    {
        $sql = "INSERT INTO students (name, course, year_level) VALUES (:name, :course, :year_level)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":name" => $name,
            ":course" => $course,
            ":year_level" => $year
        ]);
    }

    public function recordAttendance(int $studentId, string $status): bool
    {
        $sql = "INSERT INTO attendance (student_id, status, attendance_date) VALUES (:student_id, :status, CURDATE())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":student_id" => $studentId,
            ":status" => $status
        ]);
    }

    public function getStudents(): array
    {
        $sql = "SELECT id, name, course, year_level FROM students ORDER BY name ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAttendanceList(): array
    {
        $sql = "SELECT a.id, s.name, s.course, s.year_level, a.status, a.attendance_date
                FROM attendance a
                INNER JOIN students s ON a.student_id = s.id
                ORDER BY a.attendance_date DESC, a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
?>
