<?php
// check_login.php - ไฟล์ตรวจสอบการเข้าสู่ระบบ

// ต้องวาง session_start() ไว้บรรทัดแรกเพื่อเริ่มใช้งาน Session
session_start();

// ดึงการเชื่อมต่อฐานข้อมูล
include('connect.php'); 

// 1. รับค่าจากฟอร์ม login (ใช้ ?? '' เพื่อรับรองว่าตัวแปรมีค่าเสมอ)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบการเชื่อมต่อ
if (!isset($con) || !$con) { 
    die("❌ Error: การเชื่อมต่อฐานข้อมูลล้มเหลว หรือตัวแปร \$con ไม่ได้ถูกกำหนดใน connect.php");
}

// 2. Prepared Statements: ค้นหาด้วย username
// ดึงคอลัมน์ status มาด้วยเพื่อใช้ในการตรวจสอบสิทธิ์ (Admin/User)
$sql = "SELECT id, username, fullname, password, status FROM users WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Query preparation failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 3. ตรวจสอบและเปรียบเทียบรหัสผ่าน
if ($row = mysqli_fetch_assoc($result)) {
    // พบ username
    
    // ⭐ ใช้ password_verify() เพื่อเปรียบเทียบรหัสผ่านที่กรอกกับรหัสที่ถูก Hash ใน DB
    if (password_verify($password, $row['password'])) {
        // ✅ ล็อกอินสำเร็จ
        
        // 4. ตั้งค่า Session
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['status'] = $row['status']; // สถานะ: admin หรือ user
        
        // 5. Redirect ตามสถานะ
        if ($_SESSION['status'] === 'admin') {
            // ผู้ดูแลระบบ: ไปที่หน้า Admin Dashboard
            header('Location: admin/index.php'); 
        } else {
            // ผู้ใช้งานทั่วไป: ไปที่หน้า Profile
            header('Location: profile.php'); 
        }
        exit(); // สั่งจบการทำงานหลังจาก Redirect
        
    } else {
        // ❌ รหัสผ่านผิด (แสดงข้อความ debug/error)
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        
        echo "<h1>❌ ล็อกอินล้มเหลว: รหัสผ่านไม่ถูกต้อง</h1>";
        echo "<a href='login.php'>ลองอีกครั้ง</a>";
        exit();
    }

} else {
    // ไม่พบ username นี้ในระบบ
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    echo "<h1>❌ ล็อกอินล้มเหลว: ไม่พบชื่อผู้ใช้งานนี้ในระบบ</h1>";
    echo "<a href='login.php'>ลองอีกครั้ง</a>";
    exit();
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>
