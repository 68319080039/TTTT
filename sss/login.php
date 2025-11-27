<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบ</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background: linear-gradient(135deg, #a0c9ecff, #929a9dff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      border-radius: 25px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      padding: 2rem;
      text-align: center;
      position: relative;
    }

    .login-card h3 {
      color: #a0e1f9ff;
      margin-bottom: 1.5rem;
    }

    .form-control {
      border-radius: 15px;
      border: 2px solid #8dececff;
    }

    .form-control:focus {
      border-color: #98d8e3ff;
      box-shadow: 0 0 5px rgba(255, 111, 179, 0.3);
    }

    .btn-login {
      background: linear-gradient(90deg, #ff9ecd, #a5d8ff);
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 20px;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(255, 111, 179, 0.4);
    }

    .footer-links a {
      color: #ff6fb3;
      text-decoration: none;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    .cute-bg {
      position: absolute;
      width: 100px;
      height: 100px;
      border-radius: 50%;
      filter: blur(40px);
      opacity: 0.6;
      z-index: -1;
    }

    .bg1 { background-color: #ffc1e3; top: -30px; left: -40px; }
    .bg2 { background-color: #b3e5fc; bottom: -30px; right: -40px; }
  </style>
</head>

<body>

  <div class="login-card">
    <div class="cute-bg bg1"></div>
    <div class="cute-bg bg2"></div>

    <h3><i class="bi bi-person-heart me-2"></i>เข้าสู่ระบบ</h3>

    
    <form action="check_login.php" method="POST">
      <div class="mb-3 text-start">
        <label for="username" class="form-label">ชื่อผู้ใช้</label>
        <input name="username" type="text" class="form-control" id="username" placeholder="กรอกชื่อผู้ใช้" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input name="password" type="password" class="form-control" id="password" placeholder="กรอกรหัสผ่าน" required>
      </div>

      <button type="submit" class="btn btn-login w-100 mt-2">
        <i class="bi bi-door-open-fill me-1"></i> เข้าสู่ระบบ
      </button>
    </form>

    <div class="footer-links mt-4">
      <a href="#">ลืมรหัสผ่าน?</a> | 
      <a href="register_form.php">สมัครสมาชิก</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>