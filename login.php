<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';

if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit(); }

$err = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Invalid request. Please try again.';
    } else {
        $s = mysqli_prepare($con, "SELECT User_Id, username, password FROM login1 WHERE email = ? AND status = 'Enable' LIMIT 1");
        mysqli_stmt_bind_param($s, "s", $email);
        mysqli_stmt_execute($s);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        mysqli_stmt_close($s);

        $ok = false; $rehash = false;
        if ($row) {
            if (password_verify($pass, $row['password'])) {
                $ok = true;
                $rehash = password_needs_rehash($row['password'], PASSWORD_DEFAULT);
            } elseif (hash_equals($row['password'], $pass)) {
                // Legacy plain-text password: upgrade to a hash on login
                $ok = true; $rehash = true;
            }
        }
        if ($ok) {
            if ($rehash) {
                $h = password_hash($pass, PASSWORD_DEFAULT);
                $u = mysqli_prepare($con, "UPDATE login1 SET password = ? WHERE User_Id = ?");
                mysqli_stmt_bind_param($u, "si", $h, $row['User_Id']);
                mysqli_stmt_execute($u);
            }
            session_regenerate_id(true);
            $_SESSION['user_id']  = $row['User_Id'];
            $_SESSION['username'] = $row['username'];
            header('Location: dashboard.php');
            exit();
        }
        $err = 'Incorrect email or password, or the account is disabled.';
    }
}
page_header('Login', 'login.php');
?>
<form class="card form" method="POST">
  <h2 class="center">Welcome back</h2>
  <?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <label>Email</label><input type="email" name="email" value="<?php echo e($email); ?>" required>
  <label>Password</label><input type="password" name="password" required>
  <button class="btn btn-primary" type="submit">Login</button>
  <p class="center mute">New here? <a href="register.php">Create an account</a></p>
</form>
<?php page_footer(); ?>
