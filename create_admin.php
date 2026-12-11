<?php
    // ไฟล์นี้ใช้สร้างบัญชี admin คนแรกเท่านั้น สร้างเสร็จแล้วให้ลบไฟล์นี้ทิ้ง
    $message = "";
    $recovery_code = "";

    try {
        $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // ถ้ามี admin อยู่แล้ว ไม่อนุญาตให้สร้างเพิ่มจากหน้านี้
        $count = $conn->query("SELECT COUNT(*) FROM admins")->fetchColumn();

        if ($count > 0) {
            $message = "มีบัญชี admin แล้ว กรุณาลบไฟล์ create_admin.php";
        } elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST["username"];
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

            // สร้างรหัสกู้คืนแบบสุ่ม 12 ตัว เช่น 4F2A-9C1B-7D3E
            $raw = strtoupper(bin2hex(random_bytes(6)));
            $recovery_code = implode("-", str_split($raw, 4));
            $recovery_hash = password_hash($raw, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO admins (username, password, recovery_code) VALUES (?, ?, ?)");
            $stmt->execute([$username, $password, $recovery_hash]);

            $message = "สร้างบัญชี admin สำเร็จ";
        }
    } catch (PDOException $e) {
        $message = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สร้างบัญชี admin</title>
</head>
<body>
    <h1>สร้างบัญชี admin คนแรก</h1>

    <?php if ($message != "") { ?>
        <p><strong><?php echo $message; ?></strong></p>

        <?php if ($recovery_code != "") { ?>
            <p>รหัสกู้คืนของคุณคือ</p>
            <h2><?php echo $recovery_code; ?></h2>
            <p>จดรหัสนี้เก็บไว้ในที่ปลอดภัย ระบบจะแสดงเพียงครั้งเดียว ใช้รหัสนี้ตั้งรหัสผ่านใหม่เมื่อลืมรหัสผ่าน</p>
            <p>จากนั้นลบไฟล์ create_admin.php แล้วไปที่ <a href="login.php">หน้าเข้าสู่ระบบ</a></p>
        <?php } ?>
    <?php } else { ?>
        <form action="create_admin.php" method="post">
            <label for="username">ชื่อผู้ใช้:</label><br>
            <input type="text" id="username" name="username" required><br><br>

            <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัว):</label><br>
            <input type="password" id="password" name="password" minlength="8" required><br><br>

            <button type="submit">สร้างบัญชี</button>
        </form>
    <?php } ?>
</body>
</html>