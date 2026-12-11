<?php
    require "auth.php";

    $error = "";
    $message = "";
    $recovery_code = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $confirm  = $_POST["confirm"];

        if (strlen($password) < 8) {
            $error = "รหัสผ่านต้องมีอย่างน้อย 8 ตัว";
        } elseif ($password != $confirm) {
            $error = "รหัสผ่านทั้งสองช่องไม่ตรงกัน";
        } else {
            try {
                $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // ตรวจว่าชื่อผู้ใช้ซ้ำหรือไม่
                $stmt = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
                $stmt->execute([$username]);

                if ($stmt->fetchColumn() > 0) {
                    $error = "ชื่อผู้ใช้นี้มีอยู่แล้ว กรุณาใช้ชื่ออื่น";
                } else {
                    // สร้างรหัสกู้คืนแบบสุ่ม 12 ตัว
                    $raw = strtoupper(bin2hex(random_bytes(6)));
                    $recovery_code = implode("-", str_split($raw, 4));

                    $stmt = $conn->prepare("INSERT INTO admins (username, password, recovery_code) VALUES (?, ?, ?)");
                    $stmt->execute([
                        $username,
                        password_hash($password, PASSWORD_DEFAULT),
                        password_hash($raw, PASSWORD_DEFAULT)
                    ]);

                    $message = "เพิ่มผู้ดูแล " . htmlspecialchars($username) . " เรียบร้อยแล้ว";
                }
            } catch (PDOException $e) {
                $error = "เชื่อมต่อฐานข้อมูลไม่ได้ กรุณาลองใหม่";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มผู้ดูแลระบบ</title>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 60px 15px;
        }

        .login-box {
            max-width: 360px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #1e3a5f;
            font-size: 24px;
            margin-top: 0;
        }

        label {
            display: block;
            font-weight: bold;
            color: #333333;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            font-size: 15px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 11px;
            margin-top: 25px;
            font-size: 15px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            background-color: #fdecec;
            color: #b42318;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
        }

        .success {
            background-color: #ecfdf3;
            color: #067647;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .code {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1e3a5f;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>เพิ่มผู้ดูแลระบบ</h1>

        <?php if ($message != "") { ?>
            <div class="success">
                <p><?php echo $message; ?></p>
                <p>รหัสกู้คืนของผู้ดูแลคนนี้คือ</p>
                <p class="code"><?php echo $recovery_code; ?></p>
                <p>ส่งรหัสนี้ให้ผู้ดูแลคนใหม่เก็บไว้ ระบบจะแสดงเพียงครั้งเดียว</p>
            </div>
            <a class="back" href="add_admin.php">เพิ่มผู้ดูแลอีกคน</a>
        <?php } else { ?>

            <?php if ($error != "") { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <form action="add_admin.php" method="post">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" required>

                <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัว)</label>
                <input type="password" id="password" name="password" minlength="8" required>

                <label for="confirm">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm" name="confirm" minlength="8" required>

                <button type="submit">เพิ่มผู้ดูแล</button>
            </form>
        <?php } ?>

        <a class="back" href="form.php">กลับหน้าหลัก</a>
    </div>
</body>
</html>