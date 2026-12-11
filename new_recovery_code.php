<?php
    require "auth.php";

    $new_code = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        try {
            $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $raw = strtoupper(bin2hex(random_bytes(6)));
            $new_code = implode("-", str_split($raw, 4));

            $stmt = $conn->prepare("UPDATE admins SET recovery_code = ? WHERE username = ?");
            $stmt->execute([password_hash($raw, PASSWORD_DEFAULT), $_SESSION["admin"]]);
        } catch (PDOException $e) {
            $new_code = "";
            echo "<p>เกิดข้อผิดพลาด กรุณาลองใหม่</p>";
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สร้างรหัสกู้คืนใหม่</title>
</head>
<body>
    <h1>สร้างรหัสกู้คืนใหม่</h1>

    <?php if ($new_code != "") { ?>
        <p>รหัสกู้คืนใหม่ของคุณคือ</p>
        <h2><?php echo $new_code; ?></h2>
        <p>รหัสกู้คืนเดิมใช้ไม่ได้แล้ว จดรหัสใหม่นี้เก็บไว้ ระบบจะแสดงเพียงครั้งเดียว</p>
    <?php } else { ?>
        <p>บัญชี: <?php echo htmlspecialchars($_SESSION["admin"]); ?></p>
        <p>กดปุ่มด้านล่างเพื่อสร้างรหัสกู้คืนใหม่ รหัสกู้คืนเดิมจะใช้ไม่ได้ทันที</p>
        <form action="new_recovery_code.php" method="post">
            <button type="submit">สร้างรหัสกู้คืนใหม่</button>
        </form>
    <?php } ?>
    <p><a href="form.php">กลับหน้าหลัก</a></p>
</body>
</html>