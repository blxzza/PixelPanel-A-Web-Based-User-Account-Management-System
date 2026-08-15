<?php

session_start();

// 🔐 protect page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: ../login.php");
    exit();
}

// 👤 use correct session variable
$username = $_SESSION["username"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
</head>
<body class="admin-layout">

<form action = dashboard.php method = "POST" >

<div class="d-flex">

  <!-- ===== SIDEBAR ===== -->
  <div class="sidebar d-flex flex-column p-3 text-white">

  
    <div class="branding text-center mb-4 p-3">
      <h4 class="mb-1 fw-bold">PIXEL PANEL</h4>
      <small>Management</small>
    </div>

    <!-- Navigation Links -->
    <ul class="nav nav-pills flex-column">
        <li class="nav-item mb-2">
            <a href="dashboard.html" class="nav-link text-white active">
                <i class="bi bi-file-earmark-text-fill me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="profile.html" class="nav-link text-white"><i class="bi bi-person-circle me-2"></i> Profile</a>
        </li>
        <li class="nav-item mb-2">
            <a href="reports.html" class="nav-link text-white"><i class="bi bi-file-earmark-text-fill me-2"></i> Reports</a>
        </li>
        <li class="nav-item mb-2">
            <a href="analytics.html" class="nav-link text-white"><i class="bi bi-bar-chart-line-fill me-2"></i> Analytics</a>
        </li>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <li class="nav-item mt-auto">
            <a href="../login.php" class="nav-link logout-link"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </li>
    </ul>

  </div>

  <!-- ===== MAIN CONTENT ===== -->
  <div class="flex-grow-1">

      <!-- ===== TOPBAR ===== -->
      <nav class="topbar navbar navbar-light shadow-sm px-4">
          <span class="navbar-brand mb-0 h5">Admin Dashboard</span>
          <div class="d-flex align-items-center gap-2">
              <span class = "user-name"><?php echo $name; ?></span>
              <img src="../assets/img/Logo.png" width="35" class="rounded-circle">
          </div>
      </nav>

      <!-- ===== NAVBAR===== -->
      <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
          <div class="navbar-nav">
              <a class="nav-link active" href="dashboard.html">Dashboard</a>
              <a class="nav-link" href="profile.html">Profile</a>
              <a class="nav-link" href="reports.html">Reports</a>
              <a class="nav-link" href="analytics.html">Analytics</a>
          </div>
      </nav>

      <!-- ===== PAGE CONTENT ===== -->
      <div class="container mt-4">

          <h4>Dashboard Overview</h4>

          <!-- Cards -->
          <div class="row g-3 mb-4">
              <div class="col-md-3">
                  <div class="card shadow-sm border-0 rounded-4 card-pink">
                      <div class="card-body text-center">
                          <h6 class="mb-2">Total Users</h6>
                          <h3>120</h3>
                          <i class="bi bi-people-fill fs-2 mt-2 icon-pink"></i>
                      </div>
                  </div>
              </div>

              <div class="col-md-3">
                  <div class="card shadow-sm border-0 rounded-4 card-pink">
                      <div class="card-body text-center">
                          <h6 class="mb-2">Total Reports</h6>
                          <h3>45</h3>
                          <i class="bi bi-file-earmark-text-fill fs-2 mt-2 icon-pink"></i>
                      </div>
                  </div>
              </div>

              <div class="col-md-3">
                  <div class="card shadow-sm border-0 rounded-4 card-pink">
                      <div class="card-body text-center">
                          <h6 class="mb-2">Alerts</h6>
                          <h3>3</h3>
                          <i class="bi bi-exclamation-triangle-fill fs-2 mt-2 icon-pink"></i>
                      </div>
                  </div>
              </div>

              <div class="col-md-3">
                  <div class="card shadow-sm border-0 rounded-4 card-pink">
                      <div class="card-body text-center">
                          <h6 class="mb-2">Active Sessions</h6>
                          <h3>8</h3>
                          <i class="bi bi-laptop fs-2 mt-2 icon-pink"></i>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Recent Activity Table -->
          <h4>Recent Activity</h4>
          <table class="table table-hover table-striped align-middle text-center shadow-sm">
            <thead class="table-header">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Action</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>001</td>
                <td>Juan</td>
                <td>Login</td>
                <td>Success</td>
                <td>Mar 6</td>
              </tr>
              <tr>
                <td>002</td>
                <td>Maria</td>
                <td>Report Submitted</td>
                <td>Pending Review</td>
                <td>Mar 6</td>
              </tr>
              <tr>
                <td>003</td>
                <td>Pedro</td>
                <td>Logout</td>
                <td>Success</td>
                <td>Mar 5</td>
              </tr>
            </tbody>
          </table>
      </div>
  </div>
</div>
</body>
</html>