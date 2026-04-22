<?php
require_once "config.php";

$message = "";
$messageType = "";

try {
    $database = new Database();
    $system = new AttendanceSystem($database->connect());

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["add_student"])) {
            $name = trim($_POST["name"] ?? "");
            $course = trim($_POST["course"] ?? "");
            $year = trim($_POST["year"] ?? "");

            if ($name !== "" && $course !== "" && $year !== "") {
                $system->addStudent($name, $course, $year);
                $message = "Student added successfully.";
                $messageType = "success";
            } else {
                $message = "Please fill in all student fields.";
                $messageType = "error";
            }
        }

        if (isset($_POST["record_attendance"])) {
            $studentId = (int)($_POST["student_id"] ?? 0);
            $status = $_POST["status"] ?? "";

            if ($studentId > 0 && in_array($status, ["present", "absent"], true)) {
                $system->recordAttendance($studentId, $status);
                $message = "Attendance recorded successfully.";
                $messageType = "success";
            } else {
                $message = "Please select a student and status.";
                $messageType = "error";
            }
        }
    }

    $students = $system->getStudents();
    $attendanceList = $system->getAttendanceList();
} catch (Exception $e) {
    $message = "Database error: " . $e->getMessage();
    $messageType = "error";
    $students = [];
    $attendanceList = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Attendance System</h1>

        <?php if ($message !== ""): ?>
            <div class="alert <?= $messageType; ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Add Student</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" required>
                </div>
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="text" id="year" name="year" placeholder="e.g. 1st Year" required>
                </div>
                <button type="submit" name="add_student">Add Student</button>
            </form>
        </div>

        <div class="card">
            <h2>Record Attendance</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="student_id">Student</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">Select student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student["id"]; ?>">
                                <?= htmlspecialchars($student["name"] . " - " . $student["course"] . " (" . $student["year_level"] . ")"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                    </select>
                </div>
                <button type="submit" name="record_attendance">Record Attendance</button>
            </form>
        </div>

        <div class="card">
            <h2>Attendance List</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($attendanceList) === 0): ?>
                        <tr>
                            <td colspan="5" class="empty">No attendance records yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($attendanceList as $attendance): ?>
                            <tr>
                                <td><?= htmlspecialchars($attendance["attendance_date"]); ?></td>
                                <td><?= htmlspecialchars($attendance["name"]); ?></td>
                                <td><?= htmlspecialchars($attendance["course"]); ?></td>
                                <td><?= htmlspecialchars($attendance["year_level"]); ?></td>
                                <td class="<?= $attendance["status"] === "present" ? "status-present" : "status-absent"; ?>">
                                    <?= htmlspecialchars(ucfirst($attendance["status"])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
