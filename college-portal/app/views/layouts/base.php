<?php $appName = $appName ?? 'College Portal'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? $appName) ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
  </head>
  <body>
    <header class="container">
      <h1><?= htmlspecialchars($appName) ?></h1>
      <nav>
        <a href="/">Home</a> |
        <a href="/login">Login</a>
      </nav>
      <hr>
    </header>
    <main class="container">
      <?php if (!empty($content)) echo $content; ?>
    </main>
    <script src="/assets/js/app.js"></script>
  </body>
</html>
