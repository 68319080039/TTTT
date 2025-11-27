<?php
// admin/user_edit.php - หน้าฟอร์มสำหรับ Admin แก้ไขสมาชิก

session_start();
include('../connect.php'); 

// =======================================================
// ✅ 1. ตรวจสอบสิทธิ์ ADMIN
// =======================================================
if (!isset($_SESSION['id']) || $_SESSION['status'] !== 'admin') {
    echo "<h1>🚫 เข้าถึงถูกปฏิเสธ! คุณไม่มีสิทธิ์เข้าถึงหน้านี้ครับ</h1>";
    echo "<p><a href='../login.php'>👉 ไปหน้าล็อกอิน</a></p>";
    exit();
}

$loggedInName = $_SESSION['fullname'] ?? 'ผู้ดูแลระบบ';
$message = '';
$message_type = '';
$user_id = $_GET['id'] ?? null;
$user = null;

// =======================================================
// ✅ 2. ดึงข้อมูลผู้ใช้งานเดิมมาแสดง
// =======================================================
if (!empty($user_id) && is_numeric($user_id)) {
    $sql_fetch = "SELECT id, username, fullname, phone, status FROM users WHERE id = ?";
    $stmt_fetch = mysqli_prepare($con, $sql_fetch);
    mysqli_stmt_bind_param($stmt_fetch, "i", $user_id);
    mysqli_stmt_execute($stmt_fetch);
    $result_fetch = mysqli_stmt_get_result($stmt_fetch);
    
    if ($user = mysqli_fetch_assoc($result_fetch)) {
        // ดึงข้อมูลสำเร็จ
    } else {
        $message = "❌ ไม่พบสมาชิก ID: " . htmlspecialchars($user_id);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt_fetch);
} else {
    $message = "❌ ไม่ระบุ ID สมาชิกที่ต้องการแก้ไข";
    $message_type = "danger";
}

// =======================================================
// ✅ 3. ประมวลผลการแก้ไขข้อมูล (เมื่อฟอร์มถูก Submit)
// =======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && $user) {
    // รับค่าใหม่จากฟอร์ม
    $new_fullname = $_POST['fullname'] ?? $user['fullname'];
    $new_phone = $_POST['phone'] ?? $user['phone'];
    $new_status = $_POST['status'] ?? $user['status'];
    $new_password = $_POST['password'] ?? '';
    
    // SQL สำหรับ Update ข้อมูล (ไม่รวมรหัสผ่าน)
    $sql_update = "UPDATE users SET fullname = ?, phone = ?, status = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($con, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "sssi", $new_fullname, $new_phone, $new_status, $user_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        $message = "✅ แก้ไขข้อมูลสมาชิก ID: " . htmlspecialchars($user_id) . " สำเร็จแล้ว!";
        $message_type = "success";
        // อัปเดตตัวแปร $user เพื่อแสดงข้อมูลที่แก้ไขแล้วในฟอร์ม
        $user['fullname'] = $new_fullname;
        $user['phone'] = $new_phone;
        $user['status'] = $new_status;
    } else {
        $message = "❌ เกิดข้อผิดพลาดในการแก้ไขข้อมูล: " . mysqli_error($con);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt_update);
    
    // ⭐ หากมีการกรอกรหัสผ่านใหม่: Update รหัสผ่าน
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql_pass = "UPDATE users SET password = ? WHERE id = ?";
        $stmt_pass = mysqli_prepare($con, $sql_pass);
        mysqli_stmt_bind_param($stmt_pass, "si", $hashed_password, $user_id);
        
        if (mysqli_stmt_execute($stmt_pass)) {
            $message .= "<br>✅ รหัสผ่านถูกแก้ไขใหม่แล้ว!";
        } else {
             $message .= "<br>❌ ข้อผิดพลาดในการแก้ไขรหัสผ่าน: " . mysqli_error($con);
             $message_type = "danger";
        }
        mysqli_stmt_close($stmt_pass);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📝 แก้ไขสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #e9ecef; }
        .container { margin-top: 80px; max-width: 600px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🛠️ Admin Panel</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">🏠 Home</a></li>
                    <li class="nav-item"><a class="nav-link active text-warning" href="users.php">👥 Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="../profile.php">🌐 ไปหน้าส่วนตัว</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4 text-primary"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลสมาชิก ID: <?php echo htmlspecialchars($user_id); ?></h2>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($user): ?>
        <form action="user_edit.php?id=<?php echo htmlspecialchars($user_id); ?>" method="POST">
            
            <div class="mb-3">
                <label for="username" class="form-label">ชื่อผู้ใช้งาน (Username):</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
            </div>
            
            <div class="mb-3">
                <label for="fullname" class="form-label">ชื่อ-สกุล (Full Name): *</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">เบอร์โทรศัพท์ (Phone):</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">สถานะ:</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="user" <?php echo ($user['status'] == 'user' ? 'selected' : ''); ?>>User (ผู้ใช้งานทั่วไป)</option>
                    <option value="admin" <?php echo ($user['status'] == 'admin' ? 'selected' : ''); ?>>Admin (ผู้ดูแลระบบ)</option>
                </select>
            </div>
            
            <hr>
             <p class="text-danger">**ปล่อยว่าง หากไม่ต้องการเปลี่ยนรหัสผ่าน**</p>
            <div class="mb-4">
                <label for="password" class="form-label">รหัสผ่านใหม่:</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="กรอกรหัสผ่านใหม่เพื่อเปลี่ยน">
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="bi bi-save"></i> บันทึกการแก้ไข
            </button>
            <div class="text-center">
                <a href="users.php" class="text-decoration-none btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> กลับไปหน้าจัดการสมาชิก</a>
            </div>
            
        </form>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>