<?php 
    include "../config/db.php";
    include "../includes/header.php";
    include "includes/auth_secure.php"; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $gpa = $_POST['gpa'];

    $sql = "INSERT INTO students (FullName, Gender, BirthDate, GPA) VALUES ('$fullname', '$gender', '$birthdate', '$gpa')";
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} 

?>

<h2>เพิ่มนักเรียน</h2>
<form action="" method="POST">
    ชื่อ-นามสกุล: <input type="text" name="fullname" required><br>
    เพศ: <select name="gender" required>
        <option value="M">ชาย</option>
        <option value="F">หญิง</option>
    </select><br>
    วันเกิด: <input type="date" name="birthdate" required><br>
    GPA: <input type="number" step="0.01" name="gpa" required><br>
    <button type="submit">บันทึก</button>
</form>

<?php
    include "../includes/footer.php";
?>