<?php
require_once 'functions.php';
require_once 'functions.php';

$resources = [
    [
        "title" => "Our solar system",
        "description" => "Take a quick tour of the planets that orbit our Sun.",
        "image" => "assets/solarsystem.gif",
        "alt" => "A student learning about a planet",
        "linkText" => "Watch a short video",
        "linkHref" => "#study-break",
        "category" => [
            "Subject" => "SCIENCE",
            "Level" => "Beginner",
            "Length" => "2 weeks"
        ]
    ],
    [
        "title" => "Understanding fractions",
        "description" => "Learn how a whole can be divided into equal parts.",
        "image" => "assets/fraction.jpg",
        "alt" => "A circle divided into fraction parts",
        "linkText" => "Take a short break",
        "linkHref" => "#study-break",
        "category" => [
            "Subject" => "MATHEMATICS",
            "Level" => "Beginner",
            "Length" => "1 week"
        ]
    ],
    [
        "title" => "Make helpful notes",
        "description" => "Write down the main ideas so they are easier to remember.",
        "image" => "assets/noted.gif",
        "alt" => "An open notebook with study notes",
        "linkText" => "Listen to a short audio",
        "linkHref" => "#study-break",
        "category" => [
            "Subject" => "STUDY SKILLS",
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ]
    ]
];

$beginnerResources = getCoursesByLevel($resources, "Beginner");
$courseSummaries = getCourseSummaries($resources);
$totalWeeks = getTotalWeeks($resources);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Corner | Student Learning Resources</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header id="top">
    <h1>Study Corner</h1>
    <p>A simple place to learn something new.</p>
    <nav aria-label="Main navigation">
      <a href="#subjects">Subjects</a>
      <a href="#resources">Resources</a>
      <a href="#beginner-resources">Beginner picks</a>
      <a href="#course-overview">At a glance</a>
      <a href="#study-break">Study break</a>
    </nav>
  </header>

  <main>
    <section class="welcome" id="home">
      <div>
        <p class="small-heading">WELCOME, STUDENT!</p>
        <h2>Learn at your own pace.</h2>
        <p>Find friendly guides, useful study ideas, and short videos to help with your school work.</p>
        <a class="button" href="#subjects">Explore subjects</a>
      </div>
      <figure>
        <img src="assets/studyingquick.gif" alt="A student reading under a tree">
        <figcaption>Take your time. Keep being curious.</figcaption>
      </figure>
    </section>

    <section class="page-section" id="subjects">
      <h2>Choose a subject</h2>
      <div class="subject-list">
        <article class="subject-card">
          <img src="assets/mathematics.gif" alt="Colorful shapes for mathematics">
          <h3>Mathematics</h3>
          <p>Practice numbers, shapes, fractions, and more.</p>
          <a href="#resources">See a math resource</a>
        </article>
        <article class="subject-card">
          <img src="assets/science.gif" alt="A planet in space for science">
          <h3>Science</h3>
          <p>Explore the natural world, from tiny cells to space.</p>
          <a href="#resources">See a science resource</a>
        </article>
        <article class="subject-card">
          <img src="assets/reading.gif" alt="An open notebook for writing practice">
          <h3>Reading and writing</h3>
          <p>Build your reading skills and share your ideas.</p>
          <a href="#resources">See a study tip</a>
        </article>
      </div>
    </section>

    <section class="page-section resource-section" id="resources">
      <h2>Popular resources</h2>
      <div class="resource-list">
        <?php foreach ($resources as $resource): ?>
          <article class="resource-card">
            <img src="<?= htmlspecialchars($resource["image"]) ?>" alt="<?= htmlspecialchars($resource["alt"]) ?>">
            <div>
              <p class="category"><?= htmlspecialchars($resource["category"]["Subject"]) ?> · <?= htmlspecialchars($resource["category"]["Level"]) ?></p>
              <h3><?= htmlspecialchars($resource["title"]) ?></h3>
              <p><?= htmlspecialchars($resource["description"]) ?></p>
              <a href="<?= htmlspecialchars($resource["linkHref"]) ?>"><?= htmlspecialchars($resource["linkText"]) ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="page-section resource-section" id="beginner-resources">
      <h2>Beginner resources</h2>
      <div class="resource-list">
        <?php foreach ($beginnerResources as $resource): ?>
          <article class="resource-card">
            <img src="<?= htmlspecialchars($resource["image"]) ?>" alt="<?= htmlspecialchars($resource["alt"]) ?>">
            <div>
              <p class="category"><?= htmlspecialchars($resource["category"]["Subject"]) ?> · <?= htmlspecialchars($resource["category"]["Level"]) ?></p>
              <h3><?= htmlspecialchars($resource["title"]) ?></h3>
              <p><?= htmlspecialchars($resource["description"]) ?></p>
              <a href="<?= htmlspecialchars($resource["linkHref"]) ?>"><?= htmlspecialchars($resource["linkText"]) ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="page-section" id="course-overview">
      <h2>Course at a glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
    </section>

    <section class="page-section study-break" id="study-break">
      <div class="media-main">
        <h2>Take a study break</h2>
        <p>Relax for a moment with this short garden video.</p>
        <figure>
          <video controls preload="metadata" poster="assets/break.jpg" aria-label="Video of flowers in a garden">
            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
            Your browser does not support video.
          </video>
          <figcaption>Garden video sample from MDN.</figcaption>
        </figure>
      </div>

      <aside>
        <h3>Listen and relax</h3>
        <p>Play the audio while you rest your eyes.</p>
        <audio controls preload="none" aria-label="Audio clip">
          <source src="https://github.com/mdn/learning-area/raw/refs/heads/main/html/multimedia-and-embedding/tasks/audio-video/audio.mp3" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
        <h3>Study tip</h3>
        <p>Study for a little while, then stand up and stretch.</p>
        <a href="#top">Back to the top ↑</a>
      </aside>
    </section>
  </main>

  <footer>
    <p>Study Corner · Keep learning and growing.</p>
    <a href="#top">Back to top</a>
  </footer>
</body>
</html>