<?php

require __DIR__ . '/connect.php';

// Get Course ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid Course ID.');
}

// Get the existing course
$stmt = $pdo->prepare(
    'SELECT *
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute([
    'id' => $id
]);

$row = $stmt->fetch();

if (!$row) {
    exit('Course not found.');
}

$errors = [];

// Update the existing course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $level = trim($_POST['Level'] ?? '');
    $duration = trim($_POST['DurationWeeks'] ?? '');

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
        $duration,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($validDuration === false) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // IMAGE UPLOAD VALIDATION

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

    if ($file !== null) {

        if (
            !isset($file['error']) ||
            is_array($file['error'])
        ) {

            $errors[] = 'Invalid upload.';

        } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {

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
    }

    // MOVE NEW IMAGE INTO UPLOADS FOLDER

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

    // UPDATE COURSE IN DATABASE

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Course

                 SET CourseName = :name,
                     Description = :description,
                     Level = :level,
                     DurationWeeks = :duration,
                     MainImage = COALESCE(:image, MainImage)

                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'image' => $imageFile,
                'id' => $id
            ]);

            // Remove old image after successful replacement

            if (
                $imageFile !== null &&
                !empty($row['MainImage'])
            ) {

                $oldPath = __DIR__ . '/uploads/'
                         . basename($row['MainImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Return to homepage
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove newly uploaded image if database update fails

            if (
                $imagePath !== null &&
                is_file($imagePath)
            ) {

                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }

    // Keep submitted values when validation fails

    $row['CourseName'] = $courseName;
    $row['Description'] = $description;
    $row['Level'] = $level;
    $row['DurationWeeks'] = $duration;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Course - LearnHub</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="edit-page">

<header>

    <h1>LearnHub</h1>
    <p>Edit Course Details</p>

</header>

<nav>

    <a href="index.php">Home</a>

    <a href="index.php#courses">Courses</a>

    <a href="add.php">Add Course</a>

</nav>

<main>

    <section>

        <h2>Edit Course Details</h2>

        <!-- Display validation errors -->

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

        <!-- EDIT COURSE FORM -->

        <form method="post" enctype="multipart/form-data">

            <!-- Course Name -->

            <label for="CourseName">
                Course Name:
            </label>

            <input
                type="text"
                id="CourseName"
                name="CourseName"
                maxlength="100"
                value="<?= htmlspecialchars($row['CourseName']) ?>"
                required>

            <br><br>

            <!-- Description -->

            <label for="Description">
                Description:
            </label>

            <textarea
                id="Description"
                name="Description"
                required><?= htmlspecialchars($row['Description'] ?? '') ?></textarea>

            <br><br>

            <!-- Level -->

            <label for="Level">
                Level:
            </label>

            <select id="Level" name="Level">

                <option value="Beginner"
                    <?= $row['Level'] === 'Beginner' ? 'selected' : '' ?>>
                    Beginner
                </option>

                <option value="Intermediate"
                    <?= $row['Level'] === 'Intermediate' ? 'selected' : '' ?>>
                    Intermediate
                </option>

                <option value="Advanced"
                    <?= $row['Level'] === 'Advanced' ? 'selected' : '' ?>>
                    Advanced
                </option>

            </select>

            <br><br>

            <!-- Duration -->

            <label for="DurationWeeks">
                Duration (Weeks):
            </label>

            <input
                type="number"
                id="DurationWeeks"
                name="DurationWeeks"
                min="1"
                value="<?= htmlspecialchars((string)$row['DurationWeeks']) ?>"
                required>

            <br><br>

            <!-- CURRENT COURSE IMAGE -->

            <?php if (!empty($row['MainImage'])): ?>

                <label>Current Course Image:</label>

                <img
                    src="uploads/<?= rawurlencode($row['MainImage']) ?>"
                    alt="<?= htmlspecialchars($row['CourseName']) ?>"
                    class="course-preview">

            <?php endif; ?>

            <!-- CHANGE COURSE IMAGE -->

            <label for="file">
                Change Course Image:
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp">

            <p class="upload-hint">
                JPG, PNG or WEBP only. Maximum size: 2 MB.
                Leave empty to keep the current image.
            </p>

            <br>

            <!-- Submit Button -->

            <button type="submit">
                Update Course
            </button>

            <!-- Cancel -->

            <a href="index.php">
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