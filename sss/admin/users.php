<?php
// admin/users.php - หน้าจัดการสมาชิก (แสดง, ลบ)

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

// =======================================================
// ✅ 2. การจัดการลบสมาชิก (เมื่อมีการส่ง del_id มาทาง URL)
// =======================================================
if (isset($_GET['del_id']) && is_numeric($_GET['del_id'])) {
    $del_id = $_GET['del_id'];
    
    // ⭐ ป้องกัน: ห้ามลบ Admin ตัวเอง
    if ($del_id == $_SESSION['id']) {
        $delete_error = "❌ ไม่สามารถลบบัญชีผู้ดูแลระบบที่กำลังล็อกอินอยู่ได้!";
    } else {
        // ใช้ Prepared Statement ในการลบ
        $sql_delete = "DELETE FROM users WHERE id = ?";
        $stmt_delete = mysqli_prepare($con, $sql_delete);
        mysqli_stmt_bind_param($stmt_delete, "i", $del_id);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            $delete_success = "✅ ลบสมาชิก ID: $del_id สำเร็จแล้ว";
        } else {
            $delete_error = "❌ เกิดข้อผิดพลาดในการลบ: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt_delete);
        // Redirect เพื่อซ่อนพารามิเตอร์ del_id ใน URL หลังการลบ
        header('Location: users.php');
        exit();
    }
}

// =======================================================
// ✅ 3. การดึงข้อมูลสมาชิกทั้งหมด
// =======================================================
// ดึงข้อมูลทั้งหมด ยกเว้นคอลัมน์ sensitive เช่น password
$sql = "SELECT id, username, fullname, phone, status FROM users ORDER BY id DESC";
$result = mysqli_query($con, $sql);
$users = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👥 จัดการสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #e9ecef; }
        .container { margin-top: 80px; }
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

    <div class="container">
        <h2 class="mb-4 text-dark"><i class="bi bi-people-fill"></i> จัดการข้อมูลสมาชิก</h2>
        
        <?php if (isset($delete_success) || isset($delete_error)): ?>
            <div class="alert alert-<?php echo isset($delete_success) ? 'success' : 'danger'; ?> fade show" role="alert">
                <?php echo $delete_success ?? $delete_error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="text-end mb-3">
            <a href="user_add.php" class="btn btn-success"><i class="bi bi-person-plus-fill"></i> เพิ่มสมาชิกใหม่</a>
        </div>

        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>ชื่อ-สกุล</th>
                        <th>เบอร์โทร</th>
                        <th>สถานะ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo ($user['status'] == 'admin' ? 'danger' : 'success'); ?>">
                                    <?php echo htmlspecialchars($user['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary me-2">
                                    <i class="bi bi-pencil-square"></i> แก้ไข
                                </a>
                                
                                <a href="users.php?del_id=<?php echo $user['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสมาชิก: <?php echo htmlspecialchars($user['fullname']); ?>?')">
                                    <i class="bi bi-trash-fill"></i> ลบ
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">ไม่พบข้อมูลสมาชิกในระบบ</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
