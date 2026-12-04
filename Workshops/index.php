<?php

require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "HTML & CSS",
        "description" => "Learn the basics of web development.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "HTML and CSS coding",

        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "JavaScript",
        "description" => "Build interactive websites and projects.",
        "image" =>  "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
        "alt" => "JavaScript programming",

        "category" => [
            "Level" => "Beginner",
            "Length" => 7
        ]
    ],

    [
        "title" => "Python",
        "description" => "Start coding with Python programming.",
        "image" =>  "https://wallpaperbat.com/img/9676961-a-scrennshot-of-a-script-in-python.png",
        "alt" => "Python programming",

        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ]

];

$beginnerCourses =
getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

$courseSummaries =
getCourseSummaries(
    $featuredCourses
);

$totalWeeks =
getTotalWeeks(
    $featuredCourses
);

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

</nav>

<main class="container">

<section class="main-content">

<section id="courses">

<h2>Featured Courses</h2>

<div class="cards">

<?php foreach($featuredCourses as $course): ?>

<div class="card">

    <img src="<?= $course['image']; ?>"
         alt="<?= $course['alt']; ?>">

    <h3>
        <?= $course['title']; ?>
    </h3>

    <p>
        <?= $course['description']; ?>
    </p>

    <p>
        Level:
        <?= $course['category']['Level']; ?>
    </p>

    <p>
        Duration:
        <?= formatDuration(
            $course['category']['Length']
        ); ?>
    </p>

</div>

<?php endforeach; ?>

</div>

</section>

<section>

<h2>Beginner Courses</h2>

<div class="cards">

<?php foreach($beginnerCourses as $course): ?>

<div class="card">

    <img src="<?= $course['image']; ?>"
         alt="<?= $course['alt']; ?>">

    <h3>
        <?= $course['title']; ?>
    </h3>

    <p>
        <?= $course['description']; ?>
    </p>

</div>

<?php endforeach; ?>

</div>

</section>

<section>

<h2>Course At A Glance</h2>

<ul>

<?php foreach($courseSummaries as $summary): ?>

<li>
    <?= $summary; ?>
</li>

<?php endforeach; ?>

</ul>

</section>

<section>

<h2>Total Study Time</h2>

<p>
    Total Study Time:
    <?= $totalWeeks; ?>
    weeks
</p>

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

<h2> Library</h2>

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

<h2> Support Center</h2>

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