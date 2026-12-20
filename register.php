<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $error = 'Please fill in all fields.';
  } else {
    $stmt = $pdo->prepare(
      'SELECT id FROM users WHERE username = ?'
    );
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
      $error = 'That username is already taken.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare(
        'INSERT INTO users (username, password) VALUES (?, ?)'
      );
      $stmt->execute([$username, $hash]);

      header('Location: login.php');
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - LearnSphere</title>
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
      <li><a href="login.php">Login</a></li>
    </ul>
  </nav>

  <div class="page">

    <main>

      <section id="register">
        <h2>Register</h2>

        <?php if ($error): ?>
          <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Register</button>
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