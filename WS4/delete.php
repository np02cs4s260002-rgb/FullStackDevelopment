<?php
require __DIR__ . '/connect.php';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT resource_id, title, image_path
     FROM resources
     WHERE resource_id = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare(
            'DELETE FROM resources WHERE resource_id = :id'
        );
        $delete->execute(['id' => $id]);

        // Remove uploaded images, but leave original assets alone.
        if (
            !empty($resource['image_path'])
            && str_starts_with($resource['image_path'], 'uploads/')
        ) {
            $path = __DIR__ . '/uploads/' . basename($resource['image_path']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This resource could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete resource | Study Corner</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
  <h1>Delete resource</h1>
  <nav aria-label="Main navigation">
    <a href="index.php">Home</a>
  </nav>
</header>

<main>
  <section class="page-section">
    <?php if ($error !== ''): ?>
      <p class="errors"><?= h($error) ?></p>
    <?php endif; ?>

    <p>
      Are you sure you want to delete
      <strong><?= h($resource['title']) ?></strong>?
    </p>

    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
</body>
</html>