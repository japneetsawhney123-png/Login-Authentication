<?php
include('config.php');
session_start();

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all users
$result = mysqli_query($conn, "SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* 🌌 Background Animation */
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #6dd5ed, #2193b0);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      font-family: 'Inter', sans-serif;
      padding: 20px;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Header */
    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(0,0,0,0.7);
      color: #fff;
      padding: 20px 30px;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    .dashboard-header h2 { margin: 0; font-weight: 700; }
    .btn-logout {
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .btn-logout:hover {
      background: linear-gradient(90deg, #ff3f4a, #ffb347);
      transform: scale(1.05);
    }

    /* Table container */
    .table-container {
      background: rgba(255,255,255,0.95);
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    /* Table styling */
    table thead th {
      text-align: center;
    }
    table tbody td {
      text-align: center;
      vertical-align: middle;
    }
    table tbody tr:hover {
      background: rgba(30,144,255,0.1);
      transform: scale(1.01);
      transition: 0.3s;
    }

    .btn-sm {
      border-radius: 6px;
      padding: 4px 10px;
      font-size: 0.85rem;
    }

    .btn-edit {
      background: #0d6efd;
      color: #fff;
    }
    .btn-edit:hover {
      background: #0b5ed7;
      color: #fff;
    }

    .btn-delete {
      background: #dc3545;
      color: #fff;
    }
    .btn-delete:hover {
      background: #bb2d3b;
      color: #fff;
    }

    @media (max-width: 768px) {
      .dashboard-header {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="dashboard-header">
    <h2>Welcome, Admin</h2>
    <a href="logout.php" class="btn btn-logout">Logout</a>
  </div>

  <div class="table-container">
    <h4 class="mb-4">All Users</h4>
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
              <a href="edit-user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-edit">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a href="delete-user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure?')">
                <i class="bi bi-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
