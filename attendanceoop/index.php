<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow p-4 text-center">
      <h2>Welcome, <?php echo htmlspecialchars($user); ?> 👋</h2>
      <p>You are logged in as <strong><?php echo ucfirst($role); ?></strong>.</p>

      <?php if ($role === 'admin'): ?>
        <a href="admin_dashboard.php" class="btn btn-primary mt-3">Go to Admin Dashboard</a>
      <?php elseif ($role === 'student'): ?>
        <a href="student_dashboard.php" class="btn btn-success mt-3">Go to Student Dashboard</a>
      <?php endif; ?>

      <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>
  </div>

</body>
</html>