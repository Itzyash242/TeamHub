<?php
require_once 'auth.php';
require_once 'layout.php';
page_header('Home', 'index.php');
?>
<section class="hero">
  <h1>Manage your people.<br>Simply and securely.</h1>
  <p><?php echo e(SITE_NAME); ?> is a modern HR portal to manage employees and user access, with a clean dashboard and fast search.</p>
  <?php if (empty($_SESSION['user_id'])) { ?>
    <a class="btn btn-ghost" href="register.php">Create Account</a>
    <a class="btn btn-ghost" href="login.php">Login</a>
  <?php } else { ?>
    <a class="btn btn-ghost" href="dashboard.php">Go to Dashboard</a>
  <?php } ?>
</section>

<div class="grid">
  <div class="card"><h3>&#128101; Employee Directory</h3><p>Add, edit, search and remove employee records in seconds.</p></div>
  <div class="card"><h3>&#128274; Secure Access</h3><p>Hashed passwords, CSRF protection and prepared SQL statements.</p></div>
  <div class="card"><h3>&#128202; Live Dashboard</h3><p>Real-time statistics on users, employees and cities.</p></div>
</div>
<?php page_footer(); ?>
