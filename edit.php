<?php

require __DIR__ . '/connect.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ProductID, ProductName, Price, ProductImage
     FROM Products
     WHERE ProductID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Product not found.');
}

$name = $record['ProductName'];
$price = $record['Price'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Product name is required.';
    }

    if (
        $price === '' ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        (float)$price >= 100000000
    ) {
        $errors[] = 'Enter a valid product price.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;

            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;

        }
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Products
                 SET ProductName = :name,
                     Price = :price,
                     ProductImage = COALESCE(:image, ProductImage)
                 WHERE ProductID = :id'
            );

            $stmt->execute([
                'name' => $name,
                'price' => $price,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($record['ProductImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['ProductImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The product could not be saved. Please try again.';

        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product - LearnSphere</title>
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
      <li><a href="add.php">Add Product</a></li>
    </ul>
  </nav>

  <div class="page">

    <main>

      <section id="edit-product">
        <h2>Edit Product</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?= htmlspecialchars($error) ?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="name">Product Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                required
            >

            <label for="price">Price</label>

            <input
                type="number"
                id="price"
                name="price"
                step="0.01"
                min="0"
                value="<?= htmlspecialchars($price) ?>"
                required
            >

            <label for="file">
                Product Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Save Changes</button>

        </form>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN Web Docs</a> - HTML, CSS and JavaScript reference</li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener noreferrer">W3C Validator</a> - check your HTML for errors</li>
          <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener noreferrer">Flexbox Froggy</a> - learn Flexbox with a game</li>
          <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener noreferrer">Grid Garden</a> - learn CSS Grid with a game</li>
        </ul>

        <h3>Recommended order</h3>
        <ol>
          <li>HTML structure</li>
          <li>CSS styling</li>
          <li>Flexbox and Grid</li>
          <li>Responsive design</li>
        </ol>
      </section>

      <section id="news">
        <h2>Announcements</h2>
        <article>
          <h3>Workshop submissions</h3>
          <p>Upload your workshop to the student server before the next session.</p>
        </article>
      </section>

    </main>

    <aside>
      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="index.php">Back to list</a></li>
          <li><a href="add.php">Add Product</a></li>
          <li><a href="index.php#courses">All items</a></li>
        </ul>
      </section>
      <section>
        <h2>Upcoming Deadlines</h2>
        <ul>
          <li>Workshop 1: Responsive website</li>
          <li>Quiz: HTML and CSS basics</li>
        </ul>
      </section>
    </aside>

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