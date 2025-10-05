<?php
$title = 'Login';
ob_start();
?>
<h2>Login</h2>
<form method="post" action="/login">
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars((new App\Core\CSRF('_csrf', new App\Core\Session()))->token()) ?>">
  <div>
    <label>Email</label>
    <input type="email" name="email" required>
  </div>
  <div>
    <label>Password</label>
    <input type="password" name="password" required>
  </div>
  <button type="submit">Sign in</button>
</form>
<?php
$content = ob_get_clean();
include APP_PATH . '/views/layouts/base.php';
