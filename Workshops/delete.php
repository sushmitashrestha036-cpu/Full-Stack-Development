<?php

session_start();

require __DIR__ . '/connect.php';

// Get Course ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid Course ID.');
}

// Get the existing course and its image
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, MainImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute([
    'id' => $id
]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

// Generate security token
if (empty($_SESSION['delete_token'])) {

    $_SESSION['delete_token'] = bin2hex(random_bytes(32));
}

$errors = [];

// Delete only when the confirmation form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['delete_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['delete_token'], $token)
    ) {
        exit('Invalid request.');
    }

    try {

        // Delete course from database
        $stmt = $pdo->prepare(
            'DELETE FROM Course
             WHERE CourseID = :id'
        );

        $stmt->execute([
            'id' => $id
        ]);

        // Delete associated image from uploads folder
        if (!empty($record['MainImage'])) {

            $path = __DIR__ . '/uploads/'
                  . basename($record['MainImage']);

            // Avoid removing an image used by another course
            $check = $pdo->prepare(
                'SELECT COUNT(*)
                 FROM Course
                 WHERE MainImage = :image'
            );

            $check->execute([
                'image' => $record['MainImage']
            ]);

            if (
                (int)$check->fetchColumn() === 0 &&
                is_file($path)
            ) {
                unlink($path);
            }
        }

        // Redirect to homepage
        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $errors[] = 'The course could not be deleted. Please try again.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Delete Course - LearnHub</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>LearnHub</h1>
    <p>Delete Course</p>

</header>

<nav>

    <a href="index.php">Home</a>

    <a href="index.php#courses">Courses</a>

</nav>

<main class="delete-container">

    <section class="delete-section">

        <h2>Delete Course</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong>
                <?= htmlspecialchars($record['CourseName']) ?>
            </strong>?
        </p>

        <?php if (!empty($record['MainImage'])): ?>

            <img
                src="uploads/<?= rawurlencode(basename($record['MainImage'])) ?>"
                alt="Course Image"
                class="course-preview">

        <?php endif; ?>

        <p>
            This action cannot be undone.
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="delete_token"
                value="<?= htmlspecialchars($_SESSION['delete_token']) ?>">

            <button type="submit" class="delete-btn">
                Yes, Delete
            </button>

            <a href="index.php" class="cancel-btn">
                Cancel
            </a>

        </form>

    </section>

</main>

<footer>

    <p>&copy; 2026 LearnHub. All Rights Reserved.</p>

</footer>

</body>
</html>