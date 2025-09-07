<?php 
include "../config/db.php";
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $enroll_date = $_POST['enroll_date'];

    $sql = "INSERT INTO enrollments (StudentID, SubjectID, EnrollDate) 
            VALUES ('$student_id', '$subject_id', '$enroll_date')";
    if ($conn->query($sql) === TRUE) {
        echo "ลงทะเบียนเรียบร้อย <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} 
?>

<h2>ลงทะเบียนเรียน</h2>
<form method="post">

    นักเรียน:
    <select name="student_id" required>
        <option value="">-- เลือกนักเรียน --</option>
        <?php
        $students = $conn->query("SELECT StudentID, FullName FROM students ORDER BY FullName");
        while ($stu = $students->fetch_assoc()):
        ?>
            <option value="<?= $stu['StudentID']; ?>">
                <?= htmlspecialchars($stu['FullName']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    วิชา:
    <select name="subject_id" required>
        <option value="">-- เลือกวิชา --</option>
        <?php
        $subjects = $conn->query("SELECT SubjectID, SubjectName FROM subjects ORDER BY SubjectName");
        while ($sub = $subjects->fetch_assoc()):
        ?>
            <option value="<?= $sub['SubjectID']; ?>">
                <?= htmlspecialchars($sub['SubjectName']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    วันที่ลงทะเบียน:
    <input type="date" name="enroll_date" value="<?= date('Y-m-d'); ?>" required>
    <br><br>

    <button type="submit">บันทึก</button>
</form>

<?php
include "../includes/footer.php";
?>
