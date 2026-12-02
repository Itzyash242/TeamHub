<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';
require_login();

$stats = [
    'Total Users'      => db_value($con, "SELECT COUNT(*) FROM login1"),
    'Active Users'     => db_value($con, "SELECT COUNT(*) FROM login1 WHERE status = 'Enable'"),
    'Employees'        => db_value($con, "SELECT COUNT(*) FROM employee"),
    'Cities Covered'   => db_value($con, "SELECT COUNT(DISTINCT city) FROM employee"),
];
$recent = mysqli_query($con, "SELECT emp_name, area, city, email FROM employee ORDER BY emp_id DESC LIMIT 5");

page_header('Dashboard', 'dashboard.php');
?>
<h1 class="title">Dashboard</h1>
<p class="sub">Welcome back, <?php echo e($_SESSION['username']); ?>. Here is your overview.</p>

<div class="grid">
  <?php foreach ($stats as $label => $n) { ?>
    <div class="card stat"><div class="num"><?php echo $n; ?></div><div class="lbl"><?php echo e($label); ?></div></div>
  <?php } ?>
</div>

<div class="bar"><h3 style="margin:0">Recently added employees</h3><a class="btn btn-sm btn-primary" href="employee_form.php">+ Add Employee</a></div>
<div class="scroll"><table class="tbl">
  <tr><th>Name</th><th>Area</th><th>City</th><th>Email</th></tr>
  <?php while ($r = mysqli_fetch_assoc($recent)) { ?>
    <tr><td><?php echo e($r['emp_name']); ?></td><td><?php echo e($r['area']); ?></td><td><?php echo e($r['city']); ?></td><td><?php echo e($r['email']); ?></td></tr>
  <?php } ?>
</table></div>
<?php page_footer(); ?>
