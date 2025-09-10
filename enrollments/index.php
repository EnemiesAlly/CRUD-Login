<?php require __DIR__ . '/../auth_secure.php'; ?>
<?php
include "../config/db.php";
include "../includes/header.php";

$sql = "SELECT e.EnrollmentID, s.FullName AS StudentName, sub.SubjectName
FROM enrollments e
JOIN students s ON e.StudentID = s.StudentID
JOIN subjects sub ON e.SubjectID = sub.SubjectID
ORDER BY e.EnrollmentID DESC";
$result = $conn->query($sql);
?>

<h2>การลงทะเบียน</h2>
<a href="add.php">+ เพิ่มการลงทะเบียน</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ชื่อนักเรียน</th>
        <th>วิชา</th>
        
        <th>จัดการ</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['EnrollmentID'] ?></td>
        <td><?= htmlspecialchars($row['StudentName']) ?></td>
        <td><?= htmlspecialchars($row['SubjectName']) ?></td>
        
        <td>
            <a href="edit.php?id=<?= $row['EnrollmentID'] ?>">แก้ไข</a>
            <a href="delete.php?id=<?= $row['EnrollmentID'] ?>" onclick="return confirm('ยืนยันการลบ')">ลบ</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include "../includes/footer.php"; ?>