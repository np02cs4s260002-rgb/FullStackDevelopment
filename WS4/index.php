<?php
require __DIR__ . '/connect.php';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
if ($filter !== '' && !in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'level_name = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM resources' . $whereSql);
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT resource_id, title, description, image_path, image_alt,
               link_text, link_href, level_name, duration_weeks
        FROM resources' . $whereSql . '
        ORDER BY resource_id DESC
        LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();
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
    <a href="add.php">Add resource</a>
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
    <h2>Study resources</h2>

    <form method="get" action="index.php" class="search-form">
      <label>
        Search titles
        <input type="search" name="q" value="<?= h($search) ?>" placeholder="Search resources">
      </label>

      <label>
        Level
        <select name="filter">
          <option value="">All levels</option>
          <?php foreach ($allowedLevels as $level): ?>
            <option value="<?= h($level) ?>" <?= $filter === $level ? 'selected' : '' ?>>
              <?= h($level) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <button type="submit">Search</button>
      <a href="index.php">Reset</a>
    </form>

    <?php if (!$resources): ?>
      <p>No records found.</p>
    <?php else: ?>
      <div class="resource-list">
        <?php foreach ($resources as $resource): ?>
          <article class="resource-card">
            <?php if (!empty($resource['image_path'])): ?>
              <img src="<?= h($resource['image_path']) ?>" alt="<?= h($resource['image_alt']) ?>">
            <?php endif; ?>
            <div>
              <p class="category"><?= h($resource['level_name']) ?></p>
              <h3><?= h($resource['title']) ?></h3>
              <p><?= h($resource['description']) ?></p>
              <a href="<?= h($resource['link_href']) ?>"><?= h($resource['link_text']) ?></a>
              <p><?= (int) $resource['duration_weeks'] ?>
                <?= (int) $resource['duration_weeks'] === 1 ? 'week' : 'weeks' ?></p>
              <p>
                <a href="edit.php?id=<?= (int) $resource['resource_id'] ?>">Edit</a>
                |
                <a href="delete.php?id=<?= (int) $resource['resource_id'] ?>">Delete</a>
              </p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Resource pages">
        <?php for ($i = 1; $i <= $totalPages; $i++):
          $linkParams = ['page' => $i];
          if ($search !== '') {
              $linkParams['q'] = $search;
          }
          if ($filter !== '') {
              $linkParams['filter'] = $filter;
          }
          $url = 'index.php?' . http_build_query($linkParams);
        ?>
          <a href="<?= h($url) ?>" <?= $page === $i ? 'aria-current="page"' : '' ?>>
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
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