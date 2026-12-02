<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';
require_login();

// Delete (POST only, CSRF protected)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) die('Invalid request.');
    $id = (int)($_POST['id'] ?? 0);
    $s = mysqli_prepare($con, "DELETE FROM employee WHERE emp_id = ?");
    mysqli_stmt_bind_param($s, "i", $id);
    mysqli_stmt_execute($s);
    if (mysqli_stmt_affected_rows($s) > 0) flash('Employee deleted.'); else flash('Employee not found.', 'err');
    header('Location: employees.php');
    exit();
}

$q = trim($_GET['q'] ?? '');
$like = "%$q%";
$s = mysqli_prepare($con, "SELECT emp_id, emp_name, area, city, email, contactno FROM employee
                           WHERE emp_name LIKE ? OR city LIKE ? OR email LIKE ? ORDER BY emp_id");
mysqli_stmt_bind_param($s, "sss", $like, $like, $like);
mysqli_stmt_execute($s);
$res = mysqli_stmt_get_result($s);

page_header('Employees', 'employees.php');
?>
<h1 class="title">Employees</h1>
<p class="sub"><?php echo mysqli_num_rows($res); ?> record(s) found.</p>

<div class="bar">
  <form method="GET">
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search name, city or email">
    <button class="btn btn-ghost" type="submit">Search</button>
  </form>
  <a class="btn btn-primary" href="employee_form.php">+ Add Employee</a>
</div>

<div class="scroll"><table class="tbl">
  <tr><th>ID</th><th>Name</th><th>Area</th><th>City</th><th>Email</th><th>Contact</th><th>Actions</th></tr>
  <?php if (mysqli_num_rows($res) === 0) { ?>
    <tr><td colspan="7" class="center mute">No employees found.</td></tr>
  <?php } while ($r = mysqli_fetch_assoc($res)) { ?>
    <tr>
      <td><?php echo e($r['emp_id']); ?></td>
      <td><?php echo e($r['emp_name']); ?></td>
      <td><?php echo e($r['area']); ?></td>
      <td><?php echo e($r['city']); ?></td>
      <td><?php echo e($r['email']); ?></td>
      <td><?php echo e($r['contactno']); ?></td>
      <td>
        <a class="btn btn-sm btn-ghost" href="employee_form.php?id=<?php echo (int)$r['emp_id']; ?>">Edit</a>
        <form method="POST" onsubmit="return confirm('Delete this employee?');">
          <input type="hidden" name="id" value="<?php echo (int)$r['emp_id']; ?>">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php } ?>
</table></div>
<?php page_footer(); ?>
