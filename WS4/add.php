<?php
require __DIR__ . '/connect.php';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$data = [
    'subject_id' => '',
    'title' => '',
    'description' => '',
    'image_alt' => '',
    'link_text' => '',
    'link_href' => '#study-break',
    'level_name' => '',
    'duration_weeks' => '',
];

$subjects = $pdo->query(
    'SELECT subject_id, subject_name FROM subjects ORDER BY subject_name'
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $_) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if (!filter_var($data['subject_id'], FILTER_VALIDATE_INT)) {
        $errors[] = 'Choose a subject.';
    }
    if ($data['title'] === '' || mb_strlen($data['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if ($data['description'] === '') {
        $errors[] = 'Description is required.';
    }
    if ($data['link_text'] === '' || $data['link_href'] === '') {
        $errors[] = 'Link text and destination are required.';
    }
    if (!in_array($data['level_name'], ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Choose a level.';
    }
    if (
        filter_var($data['duration_weeks'], FILTER_VALIDATE_INT) === false
        || (int) $data['duration_weeks'] < 1
    ) {
        $errors[] = 'Duration must be a whole number greater than zero.';
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $maxSize = 2 * 1024 * 1024;
    $file = $_FILES['file'] ?? null;
    $mime = null;
    $imageFile = null;
    $savedImagePath = null;

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Choose an image to upload.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
        $errors[] = 'The image must be 2 MB or smaller.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!isset($allowed[$mime])) {
            $errors[] = 'Only JPG, PNG, or WEBP images are allowed.';
            $mime = null;
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $savedImagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $savedImagePath)) {
            $errors[] = 'The image could not be saved. Check that uploads exists.';
            $savedImagePath = null;
            $imageFile = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO resources
                 (subject_id, title, description, image_path, image_alt,
                  link_text, link_href, level_name, duration_weeks)
                 VALUES
                 (:subject_id, :title, :description, :image_path, :image_alt,
                  :link_text, :link_href, :level_name, :duration_weeks)'
            );

            $stmt->execute([
                'subject_id' => (int) $data['subject_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'image_path' => 'uploads/' . $imageFile,
                'image_alt' => $data['image_alt'],
                'link_text' => $data['link_text'],
                'link_href' => $data['link_href'],
                'level_name' => $data['level_name'],
                'duration_weeks' => (int) $data['duration_weeks'],
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($savedImagePath !== null && is_file($savedImagePath)) {
                unlink($savedImagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Resource could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add resource | Study Corner</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
  <h1>Add resource</h1>
  <nav aria-label="Main navigation">
    <a href="index.php">Home</a>
  </nav>
</header>

<main>
  <section class="page-section">
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= h($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <p>
        <label for="subject_id">Subject</label><br>
        <select id="subject_id" name="subject_id" required>
          <option value="">Choose subject</option>
          <?php foreach ($subjects as $subject): ?>
            <option
              value="<?= (int) $subject['subject_id'] ?>"
              <?= (string) $data['subject_id'] === (string) $subject['subject_id'] ? 'selected' : '' ?>>
              <?= h($subject['subject_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </p>

      <p>
        <label for="title">Title</label><br>
        <input id="title" name="title" maxlength="150" required value="<?= h($data['title']) ?>">
      </p>

      <p>
        <label for="description">Description</label><br>
        <textarea id="description" name="description" required><?= h($data['description']) ?></textarea>
      </p>

      <p>
        <label for="file">Choose image (JPG, PNG, or WEBP; maximum 2 MB)</label><br>
        <input
          type="file"
          id="file"
          name="file"
          accept="image/jpeg,image/png,image/webp"
          required>
      </p>

      <p>
        <label for="image_alt">Image description (alt text)</label><br>
        <input id="image_alt" name="image_alt" value="<?= h($data['image_alt']) ?>">
      </p>

      <p>
        <label for="link_text">Link text</label><br>
        <input id="link_text" name="link_text" required value="<?= h($data['link_text']) ?>">
      </p>

      <p>
        <label for="link_href">Link destination</label><br>
        <input id="link_href" name="link_href" required value="<?= h($data['link_href']) ?>">
      </p>

      <p>
        <label for="level_name">Level</label><br>
        <select id="level_name" name="level_name" required>
          <option value="">Choose level</option>
          <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
            <option value="<?= h($level) ?>" <?= $data['level_name'] === $level ? 'selected' : '' ?>>
              <?= h($level) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </p>

      <p>
        <label for="duration_weeks">Duration in weeks</label><br>
        <input
          type="number"
          id="duration_weeks"
          name="duration_weeks"
          min="1"
          required
          value="<?= h($data['duration_weeks']) ?>">
      </p>

      <button type="submit">Add resource</button>
    </form>
  </section>
</main>
</body>
</html>