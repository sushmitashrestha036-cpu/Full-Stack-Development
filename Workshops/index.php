<?php

require __DIR__ . '/connect.php';

// Get search, filter, and page values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

// Number of courses per page
$perPage = 10;

// Conditions and parameters
$where = [];
$params = [];

// Search by course name
if ($search !== '') {

    $where[] = 'c.CourseName LIKE :search';

    $params['search'] = '%' . $search . '%';
}

// Filter by course level
if ($filter !== '') {

    $where[] = 'c.Level = :filter';

    $params['filter'] = $filter;
}

// Combine conditions
$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

// Course table
$fromSql = ' FROM Course c';

// Count matching courses
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate pages
$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);

// Keep page within valid range
$page = min($page, $totalPages);

// Calculate starting position
$offset = ($page - 1) * $perPage;

// Get courses for the current page
$sql = 'SELECT
            c.CourseID,
            c.CourseName,
            c.Description,
            c.Level,
            c.MainImage,
            c.DurationWeeks'
     . $fromSql
     . $whereSql
     . ' ORDER BY c.CourseID DESC
         LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

// Bind search and filter parameters
foreach ($params as $key => $value) {

    $stmt->bindValue(':' . $key, $value);
}

// Bind pagination parameters
$stmt->bindValue(
    ':limit',
    $perPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

// Execute query
$stmt->execute();

// Fetch matching courses
$rows = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>LearnHub</title>

    <link rel="stylesheet"
          href="style.css">

</head>

<body>

<header>

    <h1>LearnHub</h1>

    <p>Your Gateway to Smart Learning</p>

</header>

<nav>

    <a href="#courses">Courses</a>

    <a href="#resources">Resources</a>

    <a href="#media">Media</a>

    <a href="#contact">Contact</a>

    <a href="add.php">Add Course</a>


</nav>

<main class="container">

<section class="main-content">

<section id="courses">

<h2>Featured Courses</h2>
<div class="course-tools">

    <form method="get" action="index.php">

        <input
            type="search"
            name="q"
            placeholder="Search courses"
            value="<?= htmlspecialchars($search) ?>">

        <select name="filter">
            <option value="">All Levels</option>

            <option value="Beginner"
                <?= $filter === 'Beginner' ? 'selected' : '' ?>>
                Beginner
            </option>

            <option value="Intermediate"
                <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
                Intermediate
            </option>

            <option value="Advanced"
                <?= $filter === 'Advanced' ? 'selected' : '' ?>>
                Advanced
            </option>
        </select>

        <button type="submit">Search</button>

    </form>

    <a href="index.php" class="reset-btn">Reset</a>

</div>

<div class="cards">

<?php if(!$rows): ?>

    <p>No records found.</p>

<?php endif; ?>

<?php foreach($rows as $course): ?>
   <div class="card">

    <?php if(!empty($course['MainImage'])): ?>

        <img
        src="uploads/<?= rawurlencode($course['MainImage']) ?>"
        alt="Course Image">

    <?php endif; ?>

    <h3>
        <?= htmlspecialchars($course['CourseName']) ?>
    </h3>

    <p>
        <?= htmlspecialchars($course['Description']) ?>
    </p>

    <p>
        Level:
        <?= htmlspecialchars($course['Level']) ?>
    </p>

    <p>
        Duration:
        <?= htmlspecialchars($course['DurationWeeks']) ?>
        weeks
    </p>

    <p>

        <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">
            Edit
        </a>

        <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">
            Delete
        </a>

    </p>

</div>

<?php endforeach; ?>


</div>

<?php if ($totalPages > 1): ?>

    <nav class="pagination" aria-label="Course pages">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php
                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);
            ?>

            <a
                href="<?= htmlspecialchars($url) ?>#courses"
                class="<?= $i === $page ? 'active' : '' ?>"
                <?= $i === $page ? 'aria-current="page"' : '' ?>>

                <?= $i ?>

            </a>

        <?php endfor; ?>

    </nav>

<?php endif; ?>

</section>
<section id="resources">

<h2>Learning Resources</h2>

<ul>

<li>E-books</li>

<li>Lecture Notes</li>

<li>Practice Quiz</li>

</ul>

</section>

<section id="media">

<h2>Video Tutorial</h2>

<video controls>

<source
src="media/html_tutorial.mp4"
type="video/mp4">

</video>

<h2>Learning Podcast</h2>

<audio controls>

<source
src="media/html_tutorial.mp3"
type="audio/mpeg">

</audio>

</section>

<section id="library">

<h2>Library</h2>

<p>
Access coding references,
ebooks and tutorials.
</p>

</section>

<section id="study-guide">

<h2>Study Guide</h2>

<p>
Follow tutorials and
practice coding exercises.
</p>

</section>

<section id="support">

<h2>Support Center</h2>

<p>
Contact instructors and get help.
</p>

</section>

</section>

<aside>

<h2>Announcements</h2>

<p>
New courses are now available.
</p>

<p>
JavaScript workshop registration open.
</p>

<h2>Quick Links</h2>

<ul>

<li>
<a href="#library">
Library
</a>
</li>

<li>
<a href="#study-guide">
Study Guide
</a>
</li>

<li>
<a href="#support">
Support Center
</a>
</li>

</ul>

</aside>

</main>

<footer id="contact">

<p>
Contact:
+977 9841472073
</p>

<p>
&copy; 2026 LearnHub
</p>

</footer>

</body>

</html>