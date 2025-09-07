<?php
    include "../config/db.php";

    if (!isset($_GET['id'])) {
        die(" ไม่พบรหัสนักเรียน"); 
    }

    $id = $_GET['id'];


    $sql = "DELETE FROM enrollments WHERE EnrollmentID=$id";


    if ($conn->query($sql)) {
        echo "ลบข้อมูลเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
?>