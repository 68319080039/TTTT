<?php
// register_save.php - ไฟล์บันทึกข้อมูลการลงทะเบียน

// ดึงการเชื่อมต่อฐานข้อมูล
include('connect.php'); 

// 1. รับค่าทั้งหมดจากฟอร์ม
$username = $_POST['username'] ?? '';
$phone = $_POST['phone'] ?? '';
$fullname = $_POST['fullname'] ?? ''; 
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// 2. ตรวจสอบข้อมูลเบื้องต้น
if (empty($username) || empty($phone) || empty($fullname) || empty($password) || empty($confirm_password)) {
    echo "<h1>❌ กรุณากรอกข้อมูลให้ครบทุกช่อง!</h1>";
    exit(); 
}
if ($password !== $confirm_password) {
    echo "<h1>❌ รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน!</h1>";
    exit();
}

// 3. ตรวจสอบ Username ซ้ำ
$sql_check = "SELECT username FROM users WHERE username = ?";
$stmt_check = mysqli_prepare($con, $sql_check);
mysqli_stmt_bind_param($stmt_check, "s", $username);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    echo "<h1>❌ ชื่อผู้ใช้งาน (Username) นี้ถูกใช้แล้ว!</h1>";
    mysqli_stmt_close($stmt_check);
    exit();
}
mysqli_stmt_close($stmt_check);

// 4. ⭐ Hashing รหัสผ่าน (ความปลอดภัยสำคัญ)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 5. บันทึกลงฐานข้อมูล (กำหนดสถานะเริ่มต้นเป็น 'user')
$sql_insert = "INSERT INTO users (username, password, fullname, phone, status) VALUES (?, ?, ?, ?, 'user')";
$stmt_insert = mysqli_prepare($con, $sql_insert);
// sssss หมายถึง string 5 ตัว (username, password, fullname, phone, status)
$status_default = 'user';
mysqli_stmt_bind_param($stmt_insert, "sssss", $username, $hashed_password, $fullname, $phone, $status_default);

if (mysqli_stmt_execute($stmt_insert)) {
    // ✅ บันทึกสำเร็จ
    mysqli_stmt_close($stmt_insert);
    echo "<h1>✅ ลงทะเบียนสำเร็จแล้ว!</h1>";
    echo "<p><a href='login.php'>👉 ไปหน้าเข้าสู่ระบบ</a></p>";
} else {
    // ❌ บันทึกล้มเหลว
    echo "<h1>❌ เกิดข้อผิดพลาดในการลงทะเบียน: " . mysqli_error($con) . "</h1>";
    mysqli_stmt_close($stmt_insert);
}

mysqli_close($con);
?>
