<?php

require __DIR__ . '/connect.php';

// Search
$search = trim($_GET['q'] ?? '');

// Filter
$filter = trim($_GET['filter'] ?? '');

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

// Prepare conditions
$where = [];
$params = [];

// Search by product name
if ($search !== '') {

    $where[] = 'm.ProductName LIKE :search';

    $params['search'] = '%' . $search . '%';

}

// Filter by price
if ($filter !== '') {

    $where[] = 'm.Price = :filter';

    $params['filter'] = $filter;

}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM Products m';

// Count total matching products
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

// Calculate pages
$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Fetch products
$sql = 'SELECT
            m.ProductID,
            m.ProductName,
            m.Price,
            m.ProductImage'
        . $fromSql . $whereSql
        . ' ORDER BY m.ProductID DESC
            LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

// Bind search and filter values
foreach ($params as $key => $value) {

    $stmt->bindValue(':' . $key, $value);

}

// Bind pagination values as integers
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();

// Get available prices for the filter dropdown
$priceQuery = $pdo->query(
    'SELECT DISTINCT Price
     FROM Products
     ORDER BY Price ASC'
);

$priceOptions = $priceQuery->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnSphere</h1>
    <p>My Student Learning Resources</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#news">News</a></li>
      <li><a href="add.php">Add Product</a></li>
    </ul>
  </nav>

  <div class="page">

    <main>

      <section id="home">
        <h2>Learn Good and Together</h2>
        <p>Welcome to my learning platform where we learn from different resources.</p>
        <figure>
          <img src="media/vector-education-logo_779267-2083.avif" width="100" alt="My company logo">
          <figcaption>Everything you need to study in one place</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Available Products</h2>

        <form method="get" action="index.php">

            <input
                type="search"
                name="q"
                placeholder="Search products..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="filter">

                <option value="">All Prices</option>

                <?php foreach ($priceOptions as $price): ?>

                    <option
                        value="<?= htmlspecialchars($price) ?>"
                        <?= $filter === (string)$price ? 'selected' : '' ?>
                    >
                        Rs. <?= htmlspecialchars($price) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="index.php">Reset</a>

        </form>

        <section class="resource-grid">

            <?php if (!$rows): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($rows as $row): ?>

                <article class="card">

                    <?php if (!empty($row['ProductImage'])): ?>

                        <img
                            src="uploads/<?= rawurlencode($row['ProductImage']) ?>"
                            alt=""
                        >

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($row['ProductName']) ?>
                    </h3>

                    <p>
                        Price: Rs.
                        <?= htmlspecialchars($row['Price']) ?>
                    </p>

                    <a href="edit.php?id=<?= (int) $row['ProductID'] ?>">
                        Edit
                    </a>

                    <a href="delete.php?id=<?= (int) $row['ProductID'] ?>">
                        Delete
                    </a>

                </article>

            <?php endforeach; ?>

        </section>

        <?php

        for ($i = 1; $i <= $totalPages; $i++) {

            $linkParams = ['page' => $i];

            if ($search !== '') {

                $linkParams['q'] = $search;

            }

            if ($filter !== '') {

                $linkParams['filter'] = $filter;

            }

            $url = 'index.php?' . http_build_query($linkParams);

            echo '<a href="' . htmlspecialchars($url) . '">'
                . $i . '</a> ';

        }

        ?>
      </section>

      <section id="glance">
        <h2>Products at a glance</h2>
        <ul>
          <?php foreach ($rows as $row): ?>
            <li>
              <?= htmlspecialchars($row["ProductName"], ENT_QUOTES, 'UTF-8') ?>
- Rs. <?= htmlspecialchars((string) $row["Price"], ENT_QUOTES, 'UTF-8') ?>
            </li>
          <?php endforeach; ?>
        </ul>
        <p>Total items: <?= count($rows) ?></p>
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

      <section id="media">
        <h2>Media Lessons</h2>

        <figure>
          <video controls width="640">
            <source src="media/video.mp4" type="video/mp4">
            Your browser does not support the video element.
          </video>
          <figcaption>Video lesson: introduction to web development.</figcaption>
        </figure>

        <figure>
          <audio controls>
            <source src="media/audio.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
          <figcaption>Focus music for studying.</figcaption>
        </figure>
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
          <li><a href="#courses">All items</a></li>
          <li><a href="#resources">Study resources</a></li>
          <li><a href="#media">Media lessons</a></li>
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
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Media</a></li>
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