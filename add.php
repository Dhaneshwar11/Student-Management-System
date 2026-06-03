<?php
session_start();
require 'includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $roll    = trim($_POST['roll_no']);
    $class   = trim($_POST['class']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!$name || !$roll || !$class) {
        $error = 'Name, Roll No and Class are required.';
    } else {
        $n = mysqli_real_escape_string($conn, $name);
        $r = mysqli_real_escape_string($conn, $roll);
        $c = mysqli_real_escape_string($conn, $class);
        $e = mysqli_real_escape_string($conn, $email);
        $p = mysqli_real_escape_string($conn, $phone);
        $a = mysqli_real_escape_string($conn, $address);

        $sql = "INSERT INTO students (name,roll_no,class,email,phone,address) VALUES ('$n','$r','$c','$e','$p','$a')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['flash'] = ['t'=>'success','x'=>'&#10003; Student added successfully!'];
            header('Location: students.php');
            exit;
        } else {
            $error = 'Roll No already exists or database error.';
        }
    }
}

require 'includes/header.php';
?>
<div class="page" style="max-width:680px">
  <div class="page-header">
    <div><h1>Add Student</h1><p>Fill in the student details below</p></div>
    <a href="students.php" class="btn btn-light">&#8592; Back</a>
  </div>

  <?php if ($error): ?>
  <div class="alert alert-danger">&#9888; <?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">Student Information</div>
    <form method="POST">
      <div class="form-grid">
        <div class="field">
          <label>Full Name *</label>
          <input name="name" placeholder="e.g. Rahul Sharma" value="<?php echo htmlspecialchars($_POST['name']??''); ?>" required>
        </div>
        <div class="field">
          <label>Roll Number *</label>
          <input name="roll_no" placeholder="e.g. 2024001" value="<?php echo htmlspecialchars($_POST['roll_no']??''); ?>" required>
        </div>
        <div class="field">
          <label>Class *</label>
          <select name="class">
            <?php foreach(['Class 1','Class 2','Class 3','Class 4','Class 5','Class 6','Class 7','Class 8','Class 9','Class 10','Class 11','Class 12'] as $cl): ?>
            <option value="<?php echo $cl; ?>" <?php echo (($_POST['class']??'Class 10')===$cl)?'selected':''; ?>><?php echo $cl; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Email Address</label>
          <input name="email" type="email" placeholder="student@school.com" value="<?php echo htmlspecialchars($_POST['email']??''); ?>">
        </div>
        <div class="field">
          <label>Phone Number</label>
          <input name="phone" placeholder="9876543210" value="<?php echo htmlspecialchars($_POST['phone']??''); ?>">
        </div>
        <div class="field full">
          <label>Address</label>
          <textarea name="address" placeholder="City, State"><?php echo htmlspecialchars($_POST['address']??''); ?></textarea>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">&#10003; Save Student</button>
        <a href="students.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
