<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Web Development",
    "description" => "Learn HTML, CSS and responsive design.",
    "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQc4lLGNoUHfPuzxjYs-fGHqAU4hPC3ilqQK-xYkp6TEA&s=10",
    "alt" => "Laptop showing website code",
    "link" => "https://developer.mozilla.org/",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks", "Modules" => "6 modules"]
  ],
  [
    "title" => "Databases",
    "description" => "Design tables and write SQL queries.",
    "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTEEmwgGMamCLNv3DSFd12m5osedAdbotsdHo9_2WZgw_po-NLFm4s9SXv&s=10",
    "alt" => "Database servers in a data center",
    "link" => "https://www.w3schools.com/sql/",
    "category" => ["Level" => "Intermediate", "Length" => "5 weeks", "Modules" => "5 modules"]
  ],
  [
    "title" => "Algorithms",
    "description" => "Practise searching, sorting and problem solving.",
    "image" => "https://cms.boardmix.com/images/articles/create-algorithm-flowchart-in-boardmix-step-2.png",
    "alt" => "Flowchart on a whiteboard showing an algorithm",
    "link" => "https://www.freecodecamp.org/",
    "category" => ["Level" => "Intermediate", "Length" => "7 weeks", "Modules" => "7 modules"]
  ],
  [
    "title" => "Networking",
    "description" => "Understand IP addresses, DNS and how data travels.",
    "image" => "https://static.vecteezy.com/system/resources/thumbnails/073/975/330/small/network-switch-component-with-connected-fiber-ports-illuminated-in-blue-light-png.png",
    "alt" => "Network cables connected to a switch",
    "link" => "https://developer.mozilla.org/",
    "category" => ["Level" => "Beginner", "Length" => "4 weeks", "Modules" => "4 modules"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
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
        <h2>Available Courses</h2>
        <div class="course-grid">

          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <ul class="meta">
                <li><?= $course["category"]["Level"] ?></li>
                <li><?= $course["category"]["Modules"] ?></li>
                <li><?= $course["category"]["Length"] ?></li>
              </ul>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener noreferrer">Start learning</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="course-grid">

          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <ul class="meta">
                <li><?= $course["category"]["Level"] ?></li>
                <li><?= $course["category"]["Modules"] ?></li>
                <li><?= $course["category"]["Length"] ?></li>
              </ul>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener noreferrer">Start learning</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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
          <li><a href="#courses">All courses</a></li>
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