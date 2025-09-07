<?php
include "../config/db.php";
include "../includes/header.php";

// ดึงข้อมูล enrollments + join ตาราง students และ subjects
// และนับจำนวนคนที่ลงทะเบียนต่อวิชา
$sql = "
    SELECT 
        e.EnrollmentID,
        s.StudentID,
        s.FullName AS StudentName,
        sub.SubjectID,
        sub.SubjectName,
        (
            SELECT COUNT(*) 
            FROM enrollments e2 
            WHERE e2.SubjectID = sub.SubjectID
        ) AS EnrollCount,
        e.EnrollDate
    FROM enrollments e
    JOIN students s ON e.StudentID = s.StudentID
    JOIN subjects sub ON e.SubjectID = sub.SubjectID
";

$result = $conn->query($sql);
?>

<h2>รายชื่อการลงทะเบียน</h2>
<a href="add.php">ลงทะเบียน</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ชื่อนักเรียน</th>
        <th>ชื่อวิชา</th>
        <th>วันที่ลงทะเบียน</th>
        <th>จัดการ</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['EnrollmentID']; ?></td>
        <td><?= $row['StudentName']; ?></td>
        <td><?= $row['SubjectName']; ?></td>
        <td><?= $row['EnrollDate']; ?></td>
        <td class="">
            <a href="delete.php?id=<?= $row['EnrollmentID']; ?>" onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
include "../includes/footer.php";
?>
