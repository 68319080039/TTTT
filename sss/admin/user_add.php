<?php
// admin/user_add.php - หน้าฟอร์มสำหรับ Admin เพิ่มสมาชิกใหม่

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
$username = $phone = $fullname = $password = ''; // ตัวแปรสำหรับเก็บค่าในฟอร์ม

// =======================================================
// ✅ 2. ประมวลผลการเพิ่มข้อมูล (เมื่อฟอร์มถูก Submit)
// =======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $fullname = $_POST['fullname'] ?? ''; 
    $password = $_POST['password'] ?? '';
    $status = $_POST['status'] ?? 'user';

    if (empty($username) || empty($fullname) || empty($password)) {
        $message = "❌ กรุณากรอกชื่อผู้ใช้งาน, ชื่อ-สกุล และรหัสผ่าน";
        $message_type = "danger";
    } else {
        // ตรวจสอบ Username ซ้ำ
        $sql_check = "SELECT id FROM users WHERE username = ?";
        $stmt_check = mysqli_prepare($con, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $message = "❌ ชื่อผู้ใช้งาน (Username) นี้ถูกใช้แล้ว!";
            $message_type = "danger";
        } else {
            // ⭐ Hashing รหัสผ่าน
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // บันทึกลงฐานข้อมูล
            $sql_insert = "INSERT INTO users (username, password, fullname, phone, status) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($con, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "sssss", $username, $hashed_password, $fullname, $phone, $status);

            if (mysqli_stmt_execute($stmt_insert)) {
                $message = "✅ เพิ่มสมาชิกใหม่: **" . htmlspecialchars($fullname) . "** สำเร็จแล้ว!";
                $message_type = "success";
                // Clear form inputs เมื่อบันทึกสำเร็จ
                $username = $phone = $fullname = $password = ''; 
            } else {
                $message = "❌ เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($con);
                $message_type = "danger";
            }
            mysqli_stmt_close($stmt_insert);
        }
        mysqli_stmt_close($stmt_check);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>➕ เพิ่มสมาชิกใหม่</title>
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
        <h2 class="mb-4 text-success"><i class="bi bi-person-plus-fill"></i> เพิ่มสมาชิกใหม่</h2>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="user_add.php" method="POST">
            
            <div class="mb-3">
                <label for="username" class="form-label">ชื่อผู้ใช้งาน (Username): *</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="fullname" class="form-label">ชื่อ-สกุล (Full Name): *</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">เบอร์โทรศัพท์ (Phone):</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน (Password): *</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="mb-4">
                <label for="status" class="form-label">สถานะ:</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="user" selected>User (ผู้ใช้งานทั่วไป)</option>
                    <option value="admin">Admin (ผู้ดูแลระบบ)</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-success w-100 mb-3">
                <i class="bi bi-save"></i> บันทึกข้อมูล
            </button>
            <div class="text-center">
                <a href="users.php" class="text-decoration-none btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> กลับไปหน้าจัดการสมาชิก</a>
            </div>
            
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
