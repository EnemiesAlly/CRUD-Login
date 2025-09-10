<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])) { die("ไม่พบรหัสวิชา"); }
$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $credit = $_POST['credit'];

    $sql = "UPDATE subjects SET SubjectName='$name', Credit='$credit' WHERE SubjectID=$id";
    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
        include "../includes/footer.php"; exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

$res = $conn->query("SELECT * FROM subjects WHERE SubjectID=$id");
$subject = $res ? $res->fetch_assoc() : null;
if (!$subject) {
    echo "ไม่พบรายวิชานี้ <a href='index.php'>กลับ</a>";
    include "../includes/footer.php"; exit;
}
?>

<h2>แก้ไขรายวิชา</h2>
<form method="POST">
    ชื่อวิชา: <input type="text" name="name" value="<?= htmlspecialchars($subject['SubjectName'] ?? '') ?>" required><br>
    หน่วยกิต: <input type="number" name="credit" min="0" value="<?= htmlspecialchars($subject['Credit'] ?? '') ?>" required><br>
    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>