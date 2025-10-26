<?php
include('config.php');
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        // Redirect based on role
        if ($row['role'] == 'admin') {
            echo "<script>window.location='admin-dashboard.php';</script>";
        } else {
            echo "<script>window.location='welcome.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Ebolt</title>

  <!-- ✅ Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6dd5ed, #2193b0);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif;
      margin: 0;
      overflow: hidden;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-card {
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(15px) saturate(180%);
      -webkit-backdrop-filter: blur(15px) saturate(180%);
      border-radius: 25px;
      padding: 50px 40px;
      width: 400px;
      text-align: center;
      box-shadow: 0 20px 50px rgba(0,0,0,0.6), 0 10px 30px rgba(0,0,0,0.4);
      border: 1px solid rgba(255,255,255,0.1);
      animation: fadeIn 1s ease;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
      z-index: 10;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 60px rgba(0,0,0,0.7), 0 15px 35px rgba(0,0,0,0.5);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-bottom: 25px;
    }
    .logo img {
      width: 32px;
      height: 32px;
    }
    .logo span {
      font-size: 24px;
      font-weight: 700;
      color: #fff;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.7);
    }

    .form-control {
      border: none;
      border-radius: 12px;
      background: rgba(255,255,255,0.1);
      color: #fff;
      padding: 12px 15px;
      margin-bottom: 15px;
      box-shadow: 0 0 0 1px rgba(255,255,255,0.1);
      transition: all 0.3s ease;
    }
    .form-control::placeholder { color: #ddd; }
    .form-control:focus {
      outline: none;
      box-shadow: 0 0 0 2px #1e90ff;
      background: rgba(255,255,255,0.15);
    }

    .btn-primary {
      width: 100%;
      padding: 12px;
      border-radius: 15px;
      border: none;
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      color: #fff;
      font-weight: 600;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #ff3f4a, #ffb347);
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    }

    .text-white a {
      color: #fff;
      text-decoration: none;
    }
    .text-white a:hover { text-decoration: underline; }

    @media (max-width: 480px) {
      .login-card { width: 90%; padding: 40px 20px; }
    }
  </style>
</head>

<body>
  <div class="login-card">
    <div class="logo">
      <img src="https://cdn-icons-png.flaticon.com/512/5968/5968534.png" alt="logo">
      <span>Login</span>
    </div>

    <h5 class="mb-4 fw-semibold text-white">Sign in with email</h5>

    <form method="post">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>

      <div class="text-end mb-3 text-white">
        <a href="#">Forgot password?</a>
      </div>

      <button type="submit" name="login" class="btn btn-primary">Get Started</button>

      <p class="mt-4 text-white">Don’t have an account? <a href="register.php">Register here</a></p>
    </form>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
