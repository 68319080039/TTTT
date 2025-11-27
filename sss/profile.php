<?php
// profile.php - หน้าแสดงข้อมูลส่วนตัว (User/Admin)

session_start();

// ---------------------------------------------
// 1. ตรวจสอบการล็อกอิน
// ---------------------------------------------
if (!isset($_SESSION['id'])) {
    echo "<h1>❌ กรุณาล็อกอินก่อน</h1>";
    echo "<p><a href='login.php'>👉 ไปหน้าล็อกอิน</a></p>";
    exit();
}

$loggedInName = $_SESSION['fullname'] ?? 'ผู้ใช้งาน';
$loggedInStatus = $_SESSION['status'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลส่วนตัว</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #dbeafe, #eff6ff);
            font-family: 'Prompt', sans-serif;
        }

        .navbar {
            background-color: #1d4ed8 !important;
        }

        .user-name-display {
            font-weight: bold;
            color: #fff !important;
        }

        .profile-card {
            max-width: 600px;
            margin-top: 100px;
            border-radius: 18px;
            background: linear-gradient(135deg, #ffffff, #e0f2fe);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.15);
        }

        .profile-icon {
            font-size: 4rem;
            color: #1d4ed8;
        }

        h2 {
            font-weight: bold;
        }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="profile.php">🔷 ระบบจัดการ</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">🏠 Home</a>
                    </li>

                    <?php if ($loggedInStatus === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="admin/index.php">🛠️ Admin Panel</a>
                        </li>
                    <?php endif; ?>

                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center">
                        <span class="navbar-text user-name-display">
                            👋 สวัสดี, <?php echo htmlspecialchars($loggedInName); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-outline-light btn-sm ms-2">ออกจากระบบ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Profile Card -->
    <div class="container d-flex justify-content-center">
        <div class="profile-card p-4 mt-4 text-center">

            <i class="bi bi-person-circle profile-icon"></i>

            <h2 class="text-primary mt-3">ข้อมูลส่วนตัว</h2>

            <p class="lead mt-3">
                ยินดีต้อนรับ, <strong><?php echo htmlspecialchars($loggedInName); ?></strong>
            </p>

            <hr>

            <p><strong>รหัสผู้ใช้ (ID):</strong> <?php echo htmlspecialchars($_SESSION['id']); ?></p>
            <p><strong>สถานะ:</strong> 
                <span class="badge bg-primary">
                    <?php echo htmlspecialchars($loggedInStatus); ?>
                </span>
            </p>

            <p class="mt-3 text-muted">คุณสามารถจัดการข้อมูลส่วนตัวและตั้งค่าต่าง ๆ ได้จากหน้านี้</p>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</body>
</html>
