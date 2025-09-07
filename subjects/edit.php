<?php 
include "../config/db.php";
include "../includes/header.php";

if (!isset($_GET['id'])){
    die("ไม่พบรหัสวิชา");
}

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['subjectname'];
    $credit = $_POST['credit'];
    $is = $_POST['iselective'];

    $sql = "UPDATE subjects 
            SET SubjectName='$name', Credit='$credit', IsElective='$is'
            WHERE SubjectID=$id";

    if ($conn->query($sql)) {
        echo "แก้ไขข้อมูลวิชาเรียบร้อยแล้ว <a href='index.php'>กลับ</a>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

$sql = "SELECT * FROM subjects WHERE SubjectID=$id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("ไม่พบข้อมูลวิชา");
}

$subject = $result->fetch_assoc();
?>

<h2>แก้ไขข้อมูลวิชา</h2>
<form method="post">
    ชื่อวิชา:
    <input type="text" name="subjectname" value="<?= $subject['SubjectName']; ?>" required><br>

    หน่วยกิจ:
    <input type="number" name="credit" value="<?= $subject['Credit']; ?>" required><br>
   
    จำนวนผู้เลือก:
    <input type="number" name="iselective" value="<?= $subject['IsElective']; ?>" required><br>


    <button type="submit">บันทึกการแก้ไข</button>
</form>

<?php include "../includes/footer.php"; ?>
