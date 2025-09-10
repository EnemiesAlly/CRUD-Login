<?php
//กำหนดค่าการเชื่อมต่อฐานข้อมูล
$host = "localhost";
$user = "root";
$pass = "";
$db = "studentmanagement";

//สร้าวงการเชื่อมต่อ
$conn = new mysqli($host, $user, $pass, $db);

//ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

?>