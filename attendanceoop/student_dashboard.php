<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit();
}
require_once __DIR__ . '/classes/Attendance.php';
require_once __DIR__ . '/classes/User.php';

$attendanceModel = new Attendance();
$userModel = new User();
$user = $userModel->findById((int)$_SESSION['user_id']);
$rows = $attendanceModel->forStudent((int)$_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Welcome, <?php echo htmlspecialchars($user['full_name'] ?? $_SESSION['username']); ?></h3>
      <a href="handleforms.php?action=logout" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Quick Check-in</h5>
        <form method="post" action="handleforms.php?action=check_in" class="row gy-2 gx-3 align-items-end">
          <div class="col-sm-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="Present" selected>Present</option>
              <option value="Absent">Absent</option>
              <option value="Excused">Excused</option>
            </select>
          </div>
          <div class="col-auto">
            <button class="btn btn-success">Check In Now</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Your Attendance History</h5>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Present?</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($rows)): ?>
                <tr><td colspan="3" class="text-center">No records yet</td></tr>
              <?php else: foreach ($rows as $r): ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['check_in_at']); ?></td>
                  <td><?php echo htmlspecialchars($r['status']); ?></td>
                  <td><?php echo ((int)$r['is_present'] === 1) ? 'Yes' : 'No'; ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>


