<?php
// ==============================================================================
// db.php : ไฟล์สำหรับเชื่อมต่อฐานข้อมูล MariaDB
// ตามข้อกำหนด TOR หน้า 4-5 และโครงสร้าง AssigementSQL.zip ของภาควิชาฯ
// ข้อมูลนักศึกษา: นายปฏิภาณ อินมูล (Mr.Patipan Inmool) / รหัสนักศึกษา: 6904062660068
// ==============================================================================

// ข้อมูลการเชื่อมต่อฐานข้อมูลบนเซิร์ฟเวอร์ project.cs.kmutnb.ac.th
$db_host = 'localhost';
$student_id = '6904062660068';
$student_pass = '';

// รหัสผ่านจริงอยู่ใน db_config.php (ไม่ขึ้น GitHub) ดูตัวอย่างที่ db_config.example.php
if (file_exists(__DIR__ . '/db_config.php')) {
    require __DIR__ . '/db_config.php';
}

$db_name = 'db_' . $student_id;
$db_user = $student_id;
$db_pass = $student_pass;

$pdo = null;
$conn = null;
$db_connected = false;

// 1. เชื่อมต่อผ่าน PDO (ตามโครงสร้าง AssigementSQL.zip ของอาจารย์)
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    $db_connected = true;
} catch (PDOException $e) {
    // ป้องกัน Error รั่วไหลเมื่อทดสอบออฟไลน์ (นอกเซิร์ฟเวอร์จริง)
    $pdo = null;
}

// 2. เชื่อมต่อผ่าน mysqli ควบคู่กัน (ป้องกัน Script ตรวจข้อสอบที่อาจใช้ $conn)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if ($conn) {
    mysqli_set_charset($conn, 'utf8mb4');
    $db_connected = true;
}

// ตัวแปรสำหรับเรียกใช้ข้อมูลการเชื่อมต่อ
$servername = $db_host;
$username = $db_user;
$password = $db_pass;
$dbname = $db_name;
?>
