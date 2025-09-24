<?php require dirname(__DIR__) . '/auth_secure.php'; ?>
<?php

include "../config/db.php";

if (!isset($_GET['id'])) {
    die("ไม่พบรหัสนักเรียน");
}

$id = $_GET['id'];
$sql = "DELETE FROM students WHERE StudentID=$id";

if ($conn->query($sql)) {
    echo "ลบข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}

?>