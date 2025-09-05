<?php
require_once __DIR__ . '/classes/Course.php';
$courseModel = new Course();
$courses = $courseModel->all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
  <h2 class="mb-4">Register</h2>
  <form action="handleforms.php?action=register" method="post">
    
    <div class="mb-3">
      <label for="email" class="form-label">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
    </div>
  <div class="mb-3">
      <label for="username" class="form-label">Full Name:</label>
      <input type="text" class="form-control" id="name" placeholder="Enter your full name" name="name" required>
    </div>
    
    <div class="mb-3">
      <label for="username" class="form-label">Username:</label>
      <input type="text" class="form-control" id="username" placeholder="Enter username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="pwd" class="form-label">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd" required>
    </div>

    <div class="mb-3">
      <label for="role" class="form-label">Role:</label>
      <select class="form-select" id="role" name="role" required>
        <option selected disabled value="">Choose role</option>
        <option value="student">Student</option>
        <option value="admin">Admin</option>
      </select>
    </div>
        <div class="mb-3">
      <label for="course" class="form-label">Select Course/Program:</label>
      <select class="form-select" id="course" name="course_id" >
        <option selected disabled value="">Choose a course</option>
        <?php if (empty($courses)): ?>
          <option disabled>No courses yet - ask admin to add</option>
        <?php else: foreach ($courses as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['code'] . ' - ' . $c['name']); ?></option>
        <?php endforeach; endif; ?>
      </select>
    </div>

 
<div class="mb-3">
  <label for="year" class="form-label">Select Year Level:</label>
  <select class="form-select" id="year" name="year" >
    <option selected disabled value="">Choose a year level</option>
    <option value="1st">1st Year</option>
    <option value="2nd">2nd Year</option>
    <option value="3rd">3rd Year</option>
    <option value="4th">4th Year</option>
  </select>
</div>

<button type="submit" class="btn btn-primary">Register</button>
<a href="login.php" class="btn btn-link">Back to login</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM/D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>