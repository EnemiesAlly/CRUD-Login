<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = $_POST['student_id'];
    $subjectId = $_POST['subject_id'];

    $sql = "INSERT INTO enrollments (StudentID, SubjectID) VALUES ('$studentId', '$subjectId')";
    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
        include "../includes/footer.php"; exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

$students = $conn->query("SELECT StudentID, FullName FROM students ORDER BY FullName");
$subjects = $conn->query("SELECT SubjectID, SubjectName FROM subjects ORDER BY SubjectName");
?>

<h2>เพิ่มการลงทะเบียน</h2>
<form method="POST">
    นักเรียน:
    <select name="student_id" required>
        <?php while($s = $students->fetch_assoc()): ?>
            <option value="<?= $s['StudentID'] ?>"><?= htmlspecialchars($s['FullName']) ?></option>
        <?php endwhile; ?>
    </select><br>

    วิชา:
    <select name="subject_id" required>
        <?php while($sub = $subjects->fetch_assoc()): ?>
            <option value="<?= $sub['SubjectID'] ?>"><?= htmlspecialchars($sub['SubjectName']) ?></option>
        <?php endwhile; ?>
    </select><br>

    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>