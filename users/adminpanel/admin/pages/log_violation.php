<?php
require_once '../../../conn.php'; // Correct relative path

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? null;
    $time = $_POST['time'] ?? null;
    $student_id = $_POST['student_id'] ?? null;
    $exam_id = $_POST['exam_id'] ?? null;

    if ($type && $time && $student_id && $exam_id) {
        $stmt = $conn->prepare("INSERT INTO violations_tbl (student_id, exam_id, violation_type, violation_time) VALUES (?, ?, ?, ?)");
        $stmt->execute([$student_id, $exam_id, $type, $time]);
        echo "Violation logged.";
    } else {
        echo "Missing parameters.";
    }
} else {
    echo "Invalid request.";
}
?>
