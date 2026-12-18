<?php

require __DIR__ . '/connect.php';

$errors = [];

$courseName = '';
$description = '';
$level = '';
$durationWeeks = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $durationWeeks = trim($_POST['durationWeeks'] ?? '');

    // Validate course information

    if ($courseName === '' || mb_strlen($courseName) > 100) {
        $errors[] = 'Course name must contain 1 to 100 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    $validDuration = filter_var(
        $durationWeeks,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($validDuration === false) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Validate uploaded image

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && !is_array($file['error']) &&
        $file['error'] !== UPLOAD_ERR_NO_FILE) {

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

    } elseif ($file !== null && is_array($file['error'])) {

        $errors[] = 'Invalid upload.';
    }

    // Move image into uploads folder

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16))
                   . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert course into database

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Course
                (CourseName, Description, Level, DurationWeeks, MainImage)

                VALUES
                (:courseName, :description, :level,
                 :durationWeeks, :image)'
            );

            $stmt->execute([
                'courseName' => $courseName,
                'description' => $description,
                'level' => $level,
                'durationWeeks' => $validDuration,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Course - LearnHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="add-page">

<header>
    <h1>LearnHub</h1>
    <p>Add a New Course</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
</nav>

<main class="container">

    <section class="main-content">

        <h2>Add New Course</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="courseName">
                Course Name
            </label>

            <input
                type="text"
                id="courseName"
                name="courseName"
                maxlength="100"
                required
                value="<?= htmlspecialchars($courseName) ?>">

            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                required><?= htmlspecialchars($description) ?></textarea>

            <label for="level">
                Level
            </label>

            <select id="level" name="level" required>

                <option value="">Select Level</option>

                <option value="Beginner"
                    <?= $level === 'Beginner' ? 'selected' : '' ?>>
                    Beginner
                </option>

                <option value="Intermediate"
                    <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                    Intermediate
                </option>

                <option value="Advanced"
                    <?= $level === 'Advanced' ? 'selected' : '' ?>>
                    Advanced
                </option>

            </select>

            <label for="durationWeeks">
                Duration (Weeks)
            </label>

            <input
                type="number"
                id="durationWeeks"
                name="durationWeeks"
                min="1"
                required
                value="<?= htmlspecialchars($durationWeeks) ?>">

            <label for="file">
                Course Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp">

            <button type="submit">
                Add Course
            </button>

            <a href="index.php">Cancel</a>

        </form>

    </section>

</main>

<footer>
    <p>&copy; 2026 LearnHub. All Rights Reserved.</p>
</footer>

</body>
</html>