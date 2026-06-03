<?php
require 'includes/db.php';
require 'includes/header.php';

$search = trim($_GET['search'] ?? '');
$sql = "SELECT * FROM students";
if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " WHERE name LIKE '%$s%' OR roll_no LIKE '%$s%' OR class LIKE '%$s%' OR email LIKE '%$s%'";
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$count  = mysqli_num_rows($result);
$flash  = $_SESSION['flash'] ?? null;
session_start();
if (isset($_SESSION['flash'])) { $flash = $_SESSION['flash']; unset($_SESSION['flash']); }

$colors = ['','avt-green','avt-amber','avt-pink'];
$pills  = ['pill-blue','pill-green','pill-amber','pill-pink'];
?>
<div class="page">
  <div class="page-header">
    <div><h1>All Students</h1><p><?php echo $count; ?> student<?php echo $count!=1?'s':''; ?> found</p></div>
    <a href="add.php" class="btn btn-primary">&#43; Add Student</a>
  </div>

  <?php if ($flash): ?>
  <div class="alert alert-<?php echo $flash['t']; ?>"><?php echo $flash['x']; ?></div>
  <?php endif; ?>

  <div class="card">
    <form method="GET" class="search-row">
      <div class="search-box">
        <span style="color:#94a3b8;font-size:14px">&#128269;</span>
        <input name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name, roll no, class...">
      </div>
      <?php if ($search): ?><a href="students.php" class="btn btn-light btn-sm">Clear</a><?php endif; ?>
    </form>

    <div class="tbl-wrap">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Roll No</th><th>Class</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($count === 0): ?>
        <tr><td colspan="7"><div class="empty"><div class="ico">&#128203;</div><p>No students found.</p></div></td></tr>
        <?php else:
        $i = 1;
        while ($s = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td style="color:#94a3b8;font-size:12px"><?php echo $i++; ?></td>
          <td><span class="avt <?php echo $colors[($i-1)%4]; ?>"><?php echo strtoupper(substr($s['name'],0,1)); ?></span><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
          <td><span class="pill pill-blue"><?php echo htmlspecialchars($s['roll_no']); ?></span></td>
          <td><span class="pill <?php echo $pills[($i-1)%4]; ?>"><?php echo htmlspecialchars($s['class']); ?></span></td>
          <td style="color:#64748b;font-size:13px"><?php echo htmlspecialchars($s['email'] ?: '—'); ?></td>
          <td style="color:#64748b;font-size:13px"><?php echo htmlspecialchars($s['phone'] ?: '—'); ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="view.php?id=<?php echo $s['id']; ?>" class="btn btn-light btn-sm">View</a>
              <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn btn-success btn-sm">Edit</a>
              <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete <?php echo htmlspecialchars($s['name']); ?>?')">Delete</a>
            </div>
          </td>
        </tr>
        <?php } endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
