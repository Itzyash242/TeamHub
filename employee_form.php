<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';
require_login();

$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$err = '';
$d   = ['emp_name' => '', 'area' => '', 'city' => '', 'email' => '', 'contactno' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($d as $k => $v) $d[$k] = trim($_POST[$k] ?? '');

    if (!csrf_check($_POST['csrf'] ?? '')) $err = 'Invalid request. Please try again.';
    elseif ($d['emp_name'] === '' || $d['area'] === '' || $d['city'] === '') $err = 'Name, area and city are required.';
    elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
    elseif (!preg_match('/^\d{10}$/', $d['contactno'])) $err = 'Contact number must be exactly 10 digits.';
    else {
        if ($id) {
            $s = mysqli_prepare($con, "UPDATE employee SET emp_name=?, area=?, city=?, email=?, contactno=? WHERE emp_id=?");
            mysqli_stmt_bind_param($s, "sssssi", $d['emp_name'], $d['area'], $d['city'], $d['email'], $d['contactno'], $id);
        } else {
            // The employee table requires a password value; employees do not log in, so it stays empty
            $s = mysqli_prepare($con, "INSERT INTO employee (emp_name, area, city, email, contactno, password) VALUES (?, ?, ?, ?, ?, '')");
            mysqli_stmt_bind_param($s, "sssss", $d['emp_name'], $d['area'], $d['city'], $d['email'], $d['contactno']);
        }
        mysqli_stmt_execute($s);
        flash($id ? 'Employee updated.' : 'Employee added.');
        header('Location: employees.php');
        exit();
    }
} elseif ($id) {
    $s = mysqli_prepare($con, "SELECT emp_name, area, city, email, contactno FROM employee WHERE emp_id = ?");
    mysqli_stmt_bind_param($s, "i", $id);
    mysqli_stmt_execute($s);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$row) { flash('Employee not found.', 'err'); header('Location: employees.php'); exit(); }
    $d = $row;
}

page_header($id ? 'Edit Employee' : 'Add Employee', 'employees.php');
?>
<form class="card form wide" method="POST">
  <h2><?php echo $id ? 'Edit Employee' : 'Add Employee'; ?></h2>
  <?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo $id; ?>">
  <label>Full Name</label><input type="text" name="emp_name" maxlength="30" value="<?php echo e($d['emp_name']); ?>" required>
  <div class="two">
    <div><label>Area</label><input type="text" name="area" maxlength="60" value="<?php echo e($d['area']); ?>" required></div>
    <div><label>City</label><input type="text" name="city" maxlength="40" value="<?php echo e($d['city']); ?>" required></div>
  </div>
  <div class="two">
    <div><label>Email</label><input type="email" name="email" maxlength="40" value="<?php echo e($d['email']); ?>" required></div>
    <div><label>Contact No (10 digits)</label><input type="text" name="contactno" pattern="\d{10}" maxlength="10" value="<?php echo e($d['contactno']); ?>" required></div>
  </div>
  <button class="btn btn-primary" type="submit"><?php echo $id ? 'Save Changes' : 'Add Employee'; ?></button>
  <p class="center"><a href="employees.php">&larr; Back to employees</a></p>
</form>
<?php page_footer(); ?>
