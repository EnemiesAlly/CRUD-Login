<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

$sql = "SELECT * FROM subjects";
$result = $conn->query($sql);
?>

<h2>รายวิชา</h2>
<a href="add.php">+ เพิ่มวิชา</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ชื่อวิชา</th>
        <th>หน่วยกิต</th>
        <th>จัดการ</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['SubjectID'] ?></td>
        <td><?= htmlspecialchars($row['SubjectName'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['Credit'] ?? '') ?></td>
        <td>
            <a href="edit.php?id=<?= $row['SubjectID'] ?>">แก้ไข</a>
            <a href="delete.php?id=<?= $row['SubjectID'] ?>" onclick="return confirm('ยืนยันการลบ')">ลบ</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include "../includes/footer.php"; ?>