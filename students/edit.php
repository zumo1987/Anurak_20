<?php require dirname(__DIR__) . '/auth_secure.php'; ?>
<?php

include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
    die("ไม่พบรหัสนักเรียน");
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fullname'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $gpa = $_POST['gpa'];

$sql = "UPDATE students SET FullName='$name', Gender='$gender',
BirthDate='$birthdate', GPA='$gpa' WHERE StudentID=$id";

if ($conn->query($sql)) {
    echo "แก้ไขข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}
} else {
    $sql = "SELECT * FROM students WHERE StudentID=$id";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        die("ไม่พบนักเรียนที่ต้องการแก้ไข");
    }

    $student = $result->fetch_assoc();
}   

?>

<h2>แก้ไขข้อมูลนักเรียน</h2>
<form method="POST">
    ชื่อ-สกุล: <input type="text" name="fullname" value="<?= $student['FullName'] ?>" require><br>
    เพศ: 
    <select name="gender">
        <option value="M" <?= ($student['Gender']=="M")?"selected":"" ?>>ชาย</option>
        <option value="F" <?= ($student['Gender']=="F")?"selected":"" ?>>หญิง</option>
    </select><br>
    วันเกิด:  <input type="date" name="birthdate" value="<?= $student['BirthDate'] ?>"><br>
    GPA: <input type="text" name="gpa" value="<?= $student['GPA'] ?>"><br>
    <button type="submit">บันทึกการแก้ไข</button>
</form>

<?php include "../includes/footer.php"; ?>