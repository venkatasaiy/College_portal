<?php
$title = 'Welcome';
ob_start();
?>
<h2>Welcome to College Portal</h2>
<p>This is the starting point. Dashboards per role to follow.</p>
<?php
$content = ob_get_clean();
include APP_PATH . '/views/layouts/base.php';
