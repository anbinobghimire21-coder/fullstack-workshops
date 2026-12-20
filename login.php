<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $user = $stmt->fetch();

  if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    header('Location: index.php');
    exit;
  }

  $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - LearnSphere</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnSphere</h1>
    <p>My Student Learning Resources</p>
  </header>

  <nav>
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Media</a></li>
      <li><a href="index.php#news">News</a></li>
      <li><a href="register.php">Register</a></li>
    </ul>
  </nav>

  <div class="page">

    <main>

      <section id="login">
        <h2>Login</h2>

        <?php if ($error): ?>
          <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Login</button>
        </form>
      </section>

    </main>

  </div>

  <footer>
    <div class="footer-grid">
      <section>
        <h2>LearnSphere</h2>
        <p>A student learning resource platform.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="index.php#courses">Courses</a></li>
          <li><a href="index.php#resources">Resources</a></li>
          <li><a href="index.php#media">Media</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <p>Kathmandu, Nepal</p>
      </section>
      <p class="copyright">&copy; 2026 LearnSphere</p>
    </div>
  </footer>

</body>
</html>