<?php require "auth.php"; ?>
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
        $id = $_POST["id"];

        try {
            $conn = new PDO("mysql:host=localhost;dbname=student_db;charset=utf8mb4", "root", "");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 1. ลบข้อมูลแถวที่เลือก
            $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);

            // 2. เรียงเลข id ใหม่ให้ต่อกัน 1, 2, 3, ...
            $conn->exec("SET @num = 0");
            $conn->exec("UPDATE students SET id = (@num := @num + 1) ORDER BY id");

            // 3. ให้คนที่ลงทะเบียนถัดไปได้เลขต่อจากเลขสุดท้าย
            $conn->exec("ALTER TABLE students AUTO_INCREMENT = 1");
        } catch (PDOException $e) {
            echo "ลบไม่สำเร็จ: " . $e->getMessage();
            exit;
        }
    }

    header("Location: list.php");
    exit;
?>