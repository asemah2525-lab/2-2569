<?php
    session_start();

    // ถ้าล็อกอินอยู่แล้ว ไปหน้าฟอร์มเลย
    if (isset($_SESSION["admin"])) {
        header("Location: form.php");
        exit;
    }

    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = $_POST["password"];

        try {
            $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin["password"])) {
                session_regenerate_id(true);
                $_SESSION["admin"] = $admin["username"];
                header("Location: form.php");
                exit;
            } else {
                $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
            }
        } catch (PDOException $e) {
            $error = "เชื่อมต่อฐานข้อมูลไม่ได้ กรุณาลองใหม่";
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแล</title>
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
    </style>
</head>
<body>
    <div class="login-box">
        <h1>เข้าสู่ระบบผู้ดูแล</h1>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form action="login.php" method="post">
            <label for="username">ชื่อผู้ใช้</label>
            <input type="text" id="username" name="username" required>

            <label for="password">รหัสผ่าน</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">เข้าสู่ระบบ</button>
        </form>
                <p style="text-align: center; margin-top: 15px;"><a href="forgot_password.php">ลืมรหัสผ่าน?</a></p>
    </div>
</body>
</html>