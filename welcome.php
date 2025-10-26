<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome | Ebolt</title>

  <!-- ✅ Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* 🌌 Background with subtle animation */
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
      position: relative;
      overflow: hidden;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* 🪟 Welcome Card with black overlay and z-index */
    .welcome-card {
      background: rgba(0, 0, 0, 0.6); /* semi-transparent black */
      backdrop-filter: blur(15px) saturate(180%);
      -webkit-backdrop-filter: blur(15px) saturate(180%);
      border-radius: 25px;
      padding: 50px 40px;
      width: 420px;
      text-align: center;
      box-shadow: 0 20px 50px rgba(0,0,0,0.6), 0 10px 30px rgba(0,0,0,0.4);
      border: 1px solid rgba(255,255,255,0.1);
      animation: fadeIn 1s ease;
      transition: transform 0.3s, box-shadow 0.3s;
      z-index: 10; /* ensure card is above background */
      position: relative;
    }

    .welcome-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 60px rgba(0,0,0,0.7), 0 15px 35px rgba(0,0,0,0.5);
    }

    /* ✨ Fade Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* 🔹 Logo */
    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-bottom: 20px;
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

    /* 🎉 Message */
    h2 {
      font-weight: 700;
      color: #fff;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.7);
    }
    p {
      color: #ddd;
      font-size: 1rem;
      margin-bottom: 35px;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    }

    /* 🚪 Logout Button */
    a.logout-btn {
      text-decoration: none;
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      color: white;
      padding: 12px 30px;
      border-radius: 15px;
      font-weight: 600;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    a.logout-btn:hover {
      background: linear-gradient(90deg, #ff3f4a, #ffb347);
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
      transform: scale(1.05);
    }

    /* Responsive */
    @media (max-width: 480px) {
      .welcome-card {
        width: 90%;
        padding: 40px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="welcome-card">
    <div class="logo">
      <img src="https://cdn-icons-png.flaticon.com/512/5968/5968534.png" alt="logo">
     
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 🎉</h2>
    <p>You have successfully logged in to your account.</p>

    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
