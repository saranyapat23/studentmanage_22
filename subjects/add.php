<?php 
    include "../config/db.php";
    include "../includes/header.php";
    include "includes/auth_secure.php"; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['subjectname'];
    $credit = $_POST['credit'];
    $elective = $_POST['iselective'];

    $sql = "INSERT INTO subjects (subjectname, credit, iselective) VALUES ('$name', '$credit', '$elective')";
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} 

?>

<h2>เพิ่มนักเรียน</h2>
<form action="" method="POST">
    ชื่อวิชา: <input type="text" name="name" required><br>
    จำนวนหน่วยกิจ: <input type="number" name="credit" required><br>
    <button type="submit">บันทึก</button>
</form>

<?php
    include "../includes/footer.php";
?>