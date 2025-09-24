<?php require dirname(__DIR__) . '/auth_secure.php'; ?>
<?php

include "../config/db.php";
include "../includes/header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['fullname'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $gpa = $_POST['gpa'];

    $sql = "INSERT INTO students (FullName, Gender, BirthDate, GPA)
    VALUES ('$name','$gender','$birthdate','$gpa')";
    if ($conn->query($sql)) {
        echo "บันทึกข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

?>

<h2>เพิ่มนักเรียน</h2>
<form method="POST">
    ชื่อ-สกุล: <input type="text" name="fullname" required><br>
    เพศ:
    <select name="gender">
        <option value="M">ชาย</option>
        <option value="F">หญิง</option>
    </select><br>
    วันเกิด: <input type="date" name="birthdate"><br>
    GPA: <input type="text" name="gpa"><br>
    <button type="submit">บันทึก</button>
</form>

<?php include "../includes/footer.php"; ?>