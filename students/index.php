

<?php
    include "../config/db.php";
    include "../includes/header.php";
    include "/../auth_secure.php"; 


$sql = "SELECT * FROM students";
$result = $conn->query($sql); ?>

<h2>รายชื่อนักเรียน</h2>
<a href="add.php">เพิ่มนักเรียน</a>
<a href="report.php" target="_blank">📃 Export PDF (ภาษาไทย)</a>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>ชื่อ-นามสกุล</th>
        <th>เพศ</th>
        <th>วันเกิด</th>
        <th>GPA</th>
        <th>จัดการ</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['StudentID']; ?></td>
        <td><?= $row['FullName'] ?></td>
        <td><?= $row['Gender']; ?></td>
        <td><?= $row['BirthDate']; ?></td>
        <td><?= $row['GPA']; ?></td>
        <td>
            <a href="edit.php?id=<?=$row['StudentID']; ?>">แก้ไข</a>
            <a href="delete.php?id=<?=$row['StudentID']; ?>" onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
    include "../includes/footer.php";
?>  