<?php
require 'includes/db.php';
require 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$s  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));
if (!$s) { header('Location: students.php'); exit; }
?>
<div class="page" style="max-width:700px">
  <div class="page-header">
    <div><h1>Student Profile</h1><p>Full details</p></div>
    <a href="students.php" class="btn btn-light">&#8592; Back</a>
  </div>

  <div class="card">
    <div style="display:flex;align-items:center;gap:18px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid #f1f5f9">
      <div style="width:62px;height:62px;border-radius:50%;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;flex-shrink:0">
        <?php echo strtoupper(substr($s['name'],0,1)); ?>
      </div>
      <div>
        <h2 style="font-size:1.15rem;font-weight:700;color:#0f172a"><?php echo htmlspecialchars($s['name']); ?></h2>
        <div style="margin-top:6px;display:flex;gap:8px">
          <span class="pill pill-blue"><?php echo htmlspecialchars($s['roll_no']); ?></span>
          <span class="pill pill-green"><?php echo htmlspecialchars($s['class']); ?></span>
        </div>
      </div>
      <div style="margin-left:auto;display:flex;gap:8px">
        <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn btn-success btn-sm">&#9998; Edit</a>
        <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">&#128465; Delete</a>
      </div>
    </div>

    <div class="detail-grid">
      <div class="detail-item">
        <label>Full Name</label>
        <p><?php echo htmlspecialchars($s['name']); ?></p>
      </div>
      <div class="detail-item">
        <label>Roll Number</label>
        <p><?php echo htmlspecialchars($s['roll_no']); ?></p>
      </div>
      <div class="detail-item">
        <label>Class</label>
        <p><?php echo htmlspecialchars($s['class']); ?></p>
      </div>
      <div class="detail-item">
        <label>Email Address</label>
        <p><?php echo htmlspecialchars($s['email'] ?: '—'); ?></p>
      </div>
      <div class="detail-item">
        <label>Phone Number</label>
        <p><?php echo htmlspecialchars($s['phone'] ?: '—'); ?></p>
      </div>
      <div class="detail-item">
        <label>Address</label>
        <p><?php echo htmlspecialchars($s['address'] ?: '—'); ?></p>
      </div>
      <div class="detail-item">
        <label>Registered On</label>
        <p><?php echo date('d M Y, h:i A', strtotime($s['created_at'])); ?></p>
      </div>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
