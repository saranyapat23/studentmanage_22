<?php

    if (session_status() === PHP_SESSION_NONE) {session_start();  }

    require __DIR__ . '/config/db.php';

    // คำนวณ BASE
$doc = rtrim(str_replace('\\','/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$root = rtrim(str_replace('\\','/', realpath(__DIR__)), '/');
$BASE = str_replace($doc, '', $root);



    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "SELECT UserID, Username FROM users WHERE Username = '$username' AND Password = MD5('$password') LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            $_SESSION['user_id'] = $user['UserID'];
            $_SESSION['username'] = $user['Username'];
            header('Location: ' . $BASE . '/index.php');
            exit;
        } else {
            $error = 'เข้าไม่ได้';
        }
    } 
    ?>

<!doctype html>
<html lang="th">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login (ไม่ปลอดภัย)</title>

  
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
  </style>
</head>

<body>
  <div class="card">
    <h2>เข้าสู่ระบบ (ไม่ปลอดภัย)</h2>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Username <input type="text" name="username" autofocus></label>
      <label>Password <input type="password" name="password"></label>
      <button type="submit">เข้าสู่ระบบ</button>
    </form>
    <p style="color:#555;margin-top:1rem">
      เดโม่ SQLi: Username = <code>' OR 1=1 #</code> + Password อะไรก็ได้ → ผ่านได้
    </p>
    <p><a href="<?= htmlspecialchars($BASE) ?>./login_secure.php">ไปแบบปลอดภัย</a></p>
  </div>
</body>

</html>