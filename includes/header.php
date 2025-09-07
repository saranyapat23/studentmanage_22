<?php
    include "../config/db.php"; ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการนักเรียน</title>
</head>
<body>
    <h1>ระบบจัดการนักเรียน</h1>
    <nav>
        <a href="/studentmanagement/index.php">หน้าแรก</a>
        <a href="/studentmanagement/students/index.php">นักเรียน</a>
        <a href="/studentmanagement/subjects/index.php">วิชา</a>
        <a href="/studentmanagement/enrollment/index.php">การลงทะเบียน</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="<?= htmlspecialchars($BASE) ?>/logout.php">ออกจากระบบ</a>
        <?php endif; ?>
    </nav>
</body>
</html>