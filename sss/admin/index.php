<?php
// admin/index.php - หน้า Dashboard ของผู้ดูแลระบบ

session_start();
include('../connect.php');

// =======================================================
// ตรวจสอบสิทธิ์ ADMIN
// =======================================================
if (!isset($_SESSION['id']) || $_SESSION['status'] !== 'admin') {
    echo "<h1>🚫 เข้าถึงถูกปฏิเสธ!</h1>";
    echo "<p><a href='../login.php'>👉 ไปหน้าล็อกอิน</a></p>";
    exit();
}

$loggedInName = $_SESSION['fullname'] ?? 'ผู้ดูแลระบบ';

// นับจำนวนผู้ใช้ทั้งหมด
$totalUsers = 0;
$sql_count = "SELECT COUNT(id) AS total FROM users";
$result_count = mysqli_query($con, $sql_count);
if ($result_count && $row = mysqli_fetch_assoc($result_count)) {
    $totalUsers = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔷 Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(to right, #dbeafe, #eff6ff);
            font-family: 'Prompt', sans-serif;
        }

        .navbar {
            background: #1d4ed8 !important;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .user-name-display {
            font-weight: bold;
            color: #fff;
        }

        /* การ์ดแบบไล่เฉด */
        .card-blue {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border: none;
            color: white;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }

        .card-green {
            background: linear-gradient(135deg, #22c55e, #15803d);
            border: none;
            color: white;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }

        .card-icon {
            font-size: 3.5rem;
            opacity: 0.85;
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
            <a class="navbar-brand" href="index.php">🔷 Admin Panel</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">🏠 Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="users.php">👥 จัดการสมาชิก</a></li>
                    <li class="nav-item"><a class="nav-link" href="../profile.php">🌐 โปรไฟล์ผู้ใช้</a></li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center">
                        <span class="navbar-text user-name-display">👋 Admin, <?php echo htmlspecialchars($loggedInName); ?></span>
                    </li>
                    <li class="nav-item">
                        <a href="../login.php" class="btn btn-outline-light btn-sm ms-2">ออกจากระบบ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="container" style="margin-top: 90px;">
        <h2 class="text-primary mb-4">📊 ภาพรวมระบบ (Admin Dashboard)</h2>

        <div class="row">

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card card-blue p-3">
                    <div class="row align-items-center">
                        <div class="col-auto"><i class="bi bi-people-fill card-icon"></i></div>
                        <div class="col">
                            <h5 class="text-uppercase">สมาชิกทั้งหมด</h5>
                            <p class="h1 mb-0"><?php echo $totalUsers; ?></p>
                        </div>
                    </div>
                    <a href="users.php" class="text-white text-decoration-none d-block mt-3">ดูรายละเอียดทั้งหมด →</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card card-green p-3">
                    <div class="row align-items-center">
                        <div class="col-auto"><i class="bi bi-shield-lock-fill card-icon"></i></div>
                        <div class="col">
                            <h5 class="text-uppercase">จำนวนผู้ดูแลระบบ</h5>
                            <p class="h1 mb-0">1</p>
                        </div>
                    </div>
                    <a href="#" class="text-white text-decoration-none d-block mt-3">ดูรายละเอียด →</a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
