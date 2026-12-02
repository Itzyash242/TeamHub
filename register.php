<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';

$err = ''; $username = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!csrf_check($_POST['csrf'] ?? '')) $err = 'Invalid request. Please try again.';
    elseif ($username === '') $err = 'Username is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
    elseif (strlen($pass) < 6) $err = 'Password must be at least 6 characters long.';
    elseif ($pass !== $confirm) $err = 'Passwords do not match.';
    else {
        $s = mysqli_prepare($con, "SELECT User_Id FROM login1 WHERE email = ?");
        mysqli_stmt_bind_param($s, "s", $email);
        mysqli_stmt_execute($s);
        mysqli_stmt_store_result($s);
        if (mysqli_stmt_num_rows($s) > 0) $err = 'This email is already registered.';
        mysqli_stmt_close($s);
    }

    if ($err === '') {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $status = 'Enable';
        $s = mysqli_prepare($con, "INSERT INTO login1 (username, email, password, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($s, "ssss", $username, $email, $hash, $status);
        mysqli_stmt_execute($s);
        flash('Account created successfully. Please log in.');
        header('Location: login.php');
        exit();
    }
}
page_header('Register', 'register.php');
?>
<form class="card form" method="POST">
  <h2 class="center">Create your account</h2>
  <?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <label>Username</label><input type="text" name="username" value="<?php echo e($username); ?>" required>
  <label>Email</label><input type="email" name="email" value="<?php echo e($email); ?>" required>
  <label>Password</label><input type="password" name="password" minlength="6" required>
  <label>Confirm Password</label><input type="password" name="confirm" minlength="6" required>
  <button class="btn btn-primary" type="submit">Register</button>
  <p class="center mute">Already have an account? <a href="login.php">Login</a></p>
</form>
<?php page_footer(); ?>
