<?php
session_name('STUMANSESS');
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
  'httponly' => true,
  'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/csrf.php';

// คำนวณ BASE
$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$app = rtrim(str_replace('\\', '/', realpath(__DIR__)), '/');
$BASE = str_replace($doc, '', $app);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf'] ?? '')
    ) {
    http_response_code(400);
    $error = 'คำขอไม่ถูกต้อง (CSRF)';
  } else {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT UserID, Username, Password FROM users WHERE Username = ? LIMIT 1");
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "s", $username);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      $user   = $result ? mysqli_fetch_assoc($result) : null;
      mysqli_stmt_close($stmt);
    }

    if ($user && $user['Password'] === md5($password)) {
      session_regenerate_id(true);
      $_SESSION['user_id']  = $user['UserID'];
      $_SESSION['username'] = $user['Username'];

      $to = $BASE . '/index.php';
      if (!empty($_GET['redirect'])) {
        $rd = filter_var($_GET['redirect'], FILTER_SANITIZE_URL);
        if (strpos($rd, '/') === 0) {
          $to = $rd;
        } // เคารพ redirect เดิม
      }
      header("Location: $to");
      exit;
    } else {
      $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
  }
}
?>
<!doctype html>
<html lang="th">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login (ปลอดภัย)</title>
  <style>
    body {
      font-family: sans-serif;
      max-width: 480px;
      margin: 3rem auto
    }

    .card {
      border: 1px solid #ddd;
      border-radius: 12px;
      padding: 1.5rem
    }

    label {
      display: block;
      margin-top: .75rem
    }

    input[type=text],
    input[type=password] {
      width: 100%;
      padding: .6rem;
      border-radius: 8px;
      border: 1px solid #ccc
    }

    .error {
      color: #b00;
      margin: .5rem 0
    }

    button {
      margin-top: 1rem;
      padding: .7rem 1rem;
      border: 0;
      border-radius: 10px
    }

    small {
      color: #666
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>เข้าสู่ระบบ (ปลอดภัย)</h2>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <label>Username <input type="text" name="username" autocomplete="username" autofocus></label>
      <label>Password <input type="password" name="password" autocomplete="current-password"></label>
      <button type="submit">เข้าสู่ระบบ</button>
    </form>
    <p style="margin-top:1rem"><a href="<?= htmlspecialchars($BASE) ?>/login_insecure.php">ไปแบบไม่ปลอดภัย (เพื่อสาธิต)</a></p>
    <small>บัญชีตัวอย่างจาก DB: <code>admin / 1234</code> (ตาราง users เก็บ MD5)</small>
  </div>
</body>

</html>