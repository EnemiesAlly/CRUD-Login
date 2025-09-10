<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $credit = $_POST['credit'];

    $sql = "INSERT INTO subjects (SubjectName, Credit) VALUES ('$name', '$credit')";
    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<h2>เพิ่มรายวิชา</h2>
<form method="POST">
    ชื่อวิชา: <input type="text" name="name" required><br>
    หน่วยกิต: <input type="number" name="credit" min="0" required><br>
    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>