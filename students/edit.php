<?php 
include "../config/db.php";
include "../includes/header.php";
include "includes/auth_secure.php"; 
if (!isset($_GET['id'])){
    die("ไม่พบรหัสนักเรียน");
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['fullname'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $gpa = $_POST['gpa'];

    $sql = "UPDATE students 
            SET FullName='$name', Gender='$gender', BirthDate='$birthdate', GPA='$gpa' 
            WHERE Studentid=$id";

    if ($conn->query($sql)) {
        echo "แก้ไขข้อมูลนักเรียนเรียบร้อยแล้ว";
    } else {
        echo "เกิดข้อผิดพลาดในการแก้ไขข้อมูลนักเรียน: " . $conn->error;
    }
}

$sql = "SELECT * FROM students WHERE Studentid=$id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("ไม่พบข้อมูลนักเรียน");
}

$student = $result->fetch_assoc();
?>


<h2>แก้ไขข้อมูลนักเรียน</h2>
<form method="post">
    ชื่อ-นามสกุล:
    <input type="text" name="fullname" value="<?= $student['FullName']; ?>" required><br>

    เพศ:
    <select name="gender" required>
        <option value="M" <?= ($student['Gender'] == "M")?"selected":""; ?>>ชาย</option>
        <option value="F" <?= ($student['Gender'] == "F")?"selected":""; ?>>หญิง</option>
    </select><br>

    วันเกิด:
    <input type="date"  name="birthdate" value="<?= $student['BirthDate']; ?>" required><br>

    GPA:
    <input type="text" name="gpa" value="<?= $student['GPA']; ?>" required>


    <button type="submit">บันทึกการแก้ไข   </button>
</form>

<?php include "../includes/footer.php"; ?>