<?php
require 'includes/db.php';
require 'includes/header.php';

$total   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students"))[0];
$classes = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT class) FROM students"))[0];
$senior  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students WHERE class IN ('Class 11','Class 12')"))[0];
$newThis = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"))[0];
$recent  = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC LIMIT 5");
$classDist = mysqli_query($conn, "SELECT class, COUNT(*) as cnt FROM students GROUP BY class ORDER BY class");
?>
<div class="page">
  <div class="page-header">
    <div><h1>Dashboard</h1><p>Welcome to Student Management System</p></div>
    <a href="add.php" class="btn btn-primary">&#43; Add Student</a>
  </div>
  <div class="stats">
    <div class="stat-card stat-blue"><div class="num"><?php echo $total; ?></div><div class="lbl">Total Students</div></div>
    <div class="stat-card stat-green"><div class="num"><?php echo $classes; ?></div><div class="lbl">Classes</div></div>
    <div class="stat-card stat-amber"><div class="num"><?php echo $senior; ?></div><div class="lbl">Senior Students</div></div>
    <div class="stat-card stat-pink"><div class="num"><?php echo $newThis; ?></div><div class="lbl">Added This Week</div></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 270px;gap:18px">
    <div class="card">
      <div class="card-title">Recent Students</div>
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Name</th><th>Roll No</th><th>Class</th><th>Email</th><th></th></tr></thead>
          <tbody>
          <?php
          $colors = ['','avt-green','avt-amber','avt-pink'];
          $pills  = ['pill-blue','pill-green','pill-amber','pill-pink'];
          $i = 0;
          while ($s = mysqli_fetch_assoc($recent)) { ?>
          <tr>
            <td><span class="avt <?php echo $colors[$i%4]; ?>"><?php echo strtoupper(substr($s['name'],0,1)); ?></span><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
            <td><span class="pill pill-blue"><?php echo htmlspecialchars($s['roll_no']); ?></span></td>
            <td><span class="pill <?php echo $pills[$i%4]; ?>"><?php echo htmlspecialchars($s['class']); ?></span></td>
            <td style="color:#64748b;font-size:13px"><?php echo htmlspecialchars($s['email'] ?: '—'); ?></td>
            <td><a href="view.php?id=<?php echo $s['id']; ?>" class="btn btn-light btn-sm">View</a></td>
          </tr>
          <?php $i++; } ?>
          </tbody>
        </table>
      </div>
      <div style="margin-top:14px"><a href="students.php" class="btn btn-light btn-sm">View All Students &#8594;</a></div>
    </div>
    <div class="card">
      <div class="card-title">Students by Class</div>
      <?php
      $bg = ['#dbeafe','#dcfce7','#fef3c7','#fce7f3','#e0e7ff','#ccfbf1','#ffedd5'];
      $fg = ['#1d4ed8','#15803d','#92400e','#9d174d','#4338ca','#0f766e','#c2410c'];
      $pi = 0;
      while ($row = mysqli_fetch_assoc($classDist)) { ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid #f1f5f9">
        <span style="font-size:13px;color:#374151"><?php echo htmlspecialchars($row['class']); ?></span>
        <span style="background:<?php echo $bg[$pi%7]; ?>;color:<?php echo $fg[$pi%7]; ?>;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600"><?php echo $row['cnt']; ?></span>
      </div>
      <?php $pi++; } ?>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
