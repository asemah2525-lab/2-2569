<?php
    session_start();

    $error = "";
    $new_code = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        // ตัดขีดและช่องว่างออก แล้วแปลงเป็นตัวพิมพ์ใหญ่ ให้พิมพ์แบบมีขีดหรือไม่มีขีดก็ได้
        $code     = strtoupper(str_replace(["-", " "], "", $_POST["recovery_code"]));
        $password = $_POST["password"];
        $confirm  = $_POST["confirm"];

        if (strlen($password) < 8) {
            $error = "รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัว";
        } elseif ($password != $confirm) {
            $error = "รหัสผ่านใหม่ทั้งสองช่องไม่ตรงกัน";
        } else {
            try {
                $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
                $stmt->execute([$username]);
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($admin && $admin["recovery_code"] != null && password_verify($code, $admin["recovery_code"])) {
                    // รหัสกู้คืนใช้ได้ครั้งเดียว จึงสร้างรหัสกู้คืนใหม่ทุกครั้งที่ใช้
                    $raw = strtoupper(bin2hex(random_bytes(6)));
                    $new_code = implode("-", str_split($raw, 4));

                    $stmt = $conn->prepare("UPDATE admins SET password = ?, recovery_code = ? WHERE id = ?");
                    $stmt->execute([
                        password_hash($password, PASSWORD_DEFAULT),
                        password_hash($raw, PASSWORD_DEFAULT),
                        $admin["id"]
                    ]);
                } else {
                    $error = "ชื่อผู้ใช้หรือรหัสกู้คืนไม่ถูกต้อง";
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
    <title>ลืมรหัสผ่าน</title>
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
        <h1>ลืมรหัสผ่าน</h1>

        <?php if ($new_code != "") { ?>
            <div class="success">
                <p>ตั้งรหัสผ่านใหม่เรียบร้อยแล้ว</p>
                <p>รหัสกู้คืนใหม่ของคุณคือ</p>
                <p class="code"><?php echo $new_code; ?></p>
                <p>รหัสกู้คืนเดิมใช้ไม่ได้แล้ว จดรหัสใหม่นี้เก็บไว้ ระบบจะแสดงเพียงครั้งเดียว</p>
            </div>
            <a class="back" href="login.php">ไปหน้าเข้าสู่ระบบ</a>
        <?php } else { ?>

            <?php if ($error != "") { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <form action="forgot_password.php" method="post">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" id="username" name="username" required>

                <label for="recovery_code">รหัสกู้คืน</label>
                <input type="text" id="recovery_code" name="recovery_code" placeholder="เช่น 4F2A-9C1B-7D3E" required>

                <label for="password">รหัสผ่านใหม่ (อย่างน้อย 8 ตัว)</label>
                <input type="password" id="password" name="password" minlength="8" required>

                <label for="confirm">ยืนยันรหัสผ่านใหม่</label>
                <input type="password" id="confirm" name="confirm" minlength="8" required>

                <button type="submit">ตั้งรหัสผ่านใหม่</button>
            </form>
            <a class="back" href="login.php">กลับไปหน้าเข้าสู่ระบบ</a>
        <?php } ?>
    </div>
</body>
</html>