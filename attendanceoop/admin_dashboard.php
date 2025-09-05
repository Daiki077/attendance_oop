<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
require_once __DIR__ . '/classes/Course.php';
require_once __DIR__ . '/classes/Attendance.php';

$courseModel = new Course();
$attendanceModel = new Attendance();
$courses = $courseModel->all();

$selectedCourseId = isset($_GET['course_id']) && $_GET['course_id'] !== '' ? (int)$_GET['course_id'] : null;
$selectedYear = $_GET['year'] ?? '';
$rows = $attendanceModel->filterByCourseAndYear($selectedCourseId, $selectedYear ?: null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Admin Dashboard</h3>
      <a href="handleforms.php?action=logout" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Add Course/Program</h5>
        <form method="post" action="handleforms.php?action=add_course" class="row gy-2 gx-3 align-items-center">
          <div class="col-sm-3">
            <input required type="text" name="code" class="form-control" placeholder="Code (e.g., BSIT)">
          </div>
          <div class="col-sm-6">
            <input required type="text" name="name" class="form-control" placeholder="Course/Program Name">
          </div>
          <div class="col-auto">
            <button class="btn btn-primary">Add</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Courses</h5>
        <div class="table-responsive">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Code</th>
                <th>Name</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($courses)): ?>
                <tr><td colspan="4" class="text-center">No courses yet</td></tr>
              <?php else: foreach ($courses as $i => $c): ?>
                <tr>
                  <td><?php echo $i + 1; ?></td>
                  <td><?php echo htmlspecialchars($c['code']); ?></td>
                  <td><?php echo htmlspecialchars($c['name']); ?></td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="editCourse(<?php echo $c['id']; ?>, '<?php echo htmlspecialchars($c['code']); ?>', '<?php echo htmlspecialchars($c['name']); ?>')">Edit</button>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Attendance Records</h5>
        <form method="get" class="row gy-2 gx-3 align-items-end mb-3">
          <div class="col-sm-4">
            <label class="form-label">Course/Program</label>
            <select name="course_id" class="form-select">
              <option value="">All</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo ($selectedCourseId === (int)$c['id']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($c['code'] . ' - ' . $c['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-sm-3">
            <label class="form-label">Year Level</label>
            <select name="year" class="form-select">
              <option value="">All</option>
              <?php foreach (['1st','2nd','3rd','4th'] as $y): ?>
                <option value="<?php echo $y; ?>" <?php echo ($selectedYear === $y) ? 'selected' : ''; ?>><?php echo $y; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-auto">
            <button class="btn btn-secondary">Filter</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Student</th>
                <th>Username</th>
                <th>Course</th>
                <th>Year</th>
                <th>Check-in Time</th>
                <th>Status</th>
                <th>Present?</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($rows)): ?>
                <tr><td colspan="7" class="text-center">No records</td></tr>
              <?php else: foreach ($rows as $r): ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['full_name'] ?? ''); ?></td>
                  <td><?php echo htmlspecialchars($r['username'] ?? ''); ?></td>
                  <td><?php echo htmlspecialchars($r['course_code'] ?? ''); ?></td>
                  <td><?php echo htmlspecialchars($r['year_level'] ?? ''); ?></td>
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
<script>
function editCourse(id, code, name) {
  const newCode = prompt('Enter new course code:', code);
  if (newCode === null) return;
  
  const newName = prompt('Enter new course name:', name);
  if (newName === null) return;
  
  if (newCode.trim() && newName.trim()) {
    const form = document.createElement('form');
    form.method = 'post';
    form.action = 'handleforms.php?action=edit_course';
    
    const courseId = document.createElement('input');
    courseId.type = 'hidden';
    courseId.name = 'course_id';
    courseId.value = id;
    
    const codeInput = document.createElement('input');
    codeInput.type = 'hidden';
    codeInput.name = 'code';
    codeInput.value = newCode.trim();
    
    const nameInput = document.createElement('input');
    nameInput.type = 'hidden';
    nameInput.name = 'name';
    nameInput.value = newName.trim();
    
    form.appendChild(courseId);
    form.appendChild(codeInput);
    form.appendChild(nameInput);
    document.body.appendChild(form);
    form.submit();
  }
}
</script>
</html>


