<?php
require_once 'dbconfig.php';
require_once 'auth.php';
require_once 'layout.php';
require_login();

// Enable/Disable or Delete a user (POST only, CSRF protected)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) die('Invalid request.');
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id === (int)$_SESSION['user_id']) {
        flash('You cannot change or delete your own account.', 'err');
    } elseif ($action === 'toggle') {
        $s = mysqli_prepare($con, "UPDATE login1 SET status = IF(status = 'Enable', 'Disable', 'Enable') WHERE User_Id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        mysqli_stmt_execute($s);
        flash('User status updated.');
    } elseif ($action === 'delete') {
        $s = mysqli_prepare($con, "DELETE FROM login1 WHERE User_Id = ?");
        mysqli_stmt_bind_param($s, "i", $id);
        mysqli_stmt_execute($s);
        flash('User deleted.');
    }
    header('Location: users.php');
    exit();
}

$res = mysqli_query($con, "SELECT User_Id, username, email, status FROM login1 ORDER BY username");
page_header('Users', 'users.php');
?>
<h1 class="title">Users</h1>
<p class="sub">Control who can access the portal.</p>

<div class="scroll"><table class="tbl">
  <tr><th>ID</th><th>Username</th><th>Email</th><th>Status</th><th>Actions</th></tr>
  <?php while ($r = mysqli_fetch_assoc($res)) {
      $on = $r['status'] === 'Enable'; $self = (int)$r['User_Id'] === (int)$_SESSION['user_id']; ?>
    <tr>
      <td><?php echo e($r['User_Id']); ?></td>
      <td><?php echo e($r['username']); ?><?php echo $self ? ' <span class="mute">(you)</span>' : ''; ?></td>
      <td><?php echo e($r['email']); ?></td>
      <td><span class="badge <?php echo $on ? 'on' : 'off'; ?>"><?php echo $on ? 'Active' : 'Disabled'; ?></span></td>
      <td>
        <?php if (!$self) { ?>
        <form method="POST">
          <input type="hidden" name="id" value="<?php echo (int)$r['User_Id']; ?>">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <button class="btn btn-sm btn-ghost" name="action" value="toggle"><?php echo $on ? 'Disable' : 'Enable'; ?></button>
          <button class="btn btn-sm btn-danger" name="action" value="delete" onclick="return confirm('Delete this user?');">Delete</button>
        </form>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
</table></div>
<?php page_footer(); ?>
