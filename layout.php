<?php
// Shared layout: change SITE_NAME to your company / project name
const SITE_NAME = 'TeamHub';

function flash($msg, $type = 'ok') { $_SESSION['flash'] = [$msg, $type]; }

function db_value($con, $sql) {
    return (int)mysqli_fetch_row(mysqli_query($con, $sql))[0];
}

function page_header($title, $active = '') {
    $in = !empty($_SESSION['user_id']);
    $links = $in
        ? ['dashboard.php' => 'Dashboard', 'employees.php' => 'Employees', 'users.php' => 'Users']
        : ['index.php' => 'Home', 'login.php' => 'Login', 'register.php' => 'Register'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($title . ' | ' . SITE_NAME); ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="<?php echo $in ? 'dashboard.php' : 'index.php'; ?>"><span>&#9670;</span> <?php echo e(SITE_NAME); ?></a>
    <nav>
      <?php foreach ($links as $href => $label) { ?>
        <a href="<?php echo $href; ?>" class="<?php echo $active === $href ? 'active' : ''; ?>"><?php echo $label; ?></a>
      <?php } ?>
      <?php if ($in) { ?>
        <span class="who"><?php echo e($_SESSION['username']); ?></span>
        <a class="btn btn-sm btn-ghost" href="logout.php">Logout</a>
      <?php } else { ?>
        <a class="btn btn-sm btn-primary" href="register.php">Get Started</a>
      <?php } ?>
    </nav>
  </div>
</header>
<main class="wrap">
<?php
    if (!empty($_SESSION['flash'])) {
        [$m, $t] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . ($t === 'err' ? 'err' : 'ok') . '">' . e($m) . '</div>';
    }
}

function page_footer() { ?>
</main>
<footer class="foot">&copy; <?php echo date('Y'); ?> <?php echo e(SITE_NAME); ?>. Built with PHP &amp; MySQL.</footer>
</body>
</html>
<?php }
