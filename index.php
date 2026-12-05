<?php
require_once 'function.php';
require_once 'function.php';

// TASK 2
$featuredCourses = [
    [
        "title" => "1. HTML & CSS Basics",
        "lead" => "HTML is the skeleton of a website, and CSS is the clothing and style that makes it look good.",
        "description" => "HTML is the basic building block of a website that adds content like headings, paragraphs, images, and videos, while CSS is the styling language that adds colors, fonts, spacing, and layouts to make the website look neat and work well on both phones and computers.",
        "image" => "https://miro.medium.com/1*Owju5HOlfuThaeLsyyS40Q.png",
        "alt" => "HTML and CSS image",
        "featured" => false,
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "2. JavaScript",
        "lead" => "JavaScript is the brain and muscles of a website that makes it move, think, and respond when you click or type.",
        "description" => "JavaScript is the programming language that makes a website interactive and alive by letting it respond to user actions, such as clicking buttons, checking forms, showing alerts, or updating content on the screen without reloading the page.",
        "image" => "https://media.istockphoto.com/id/1284271878/photo/javascript-inscription-against-laptop-and-code-background-learn-javascript-programming.jpg?s=612x612&w=0&k=20&c=H9FI5X3ZBQIyEijvhJc-jv5McwCh-BxqQPxee9Aoa08=",
        "alt" => "JavaScript image",
        "featured" => false,
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "3. Web Security Fundamentals",
        "lead" => "Web Security is the lock and alarm system of a website that protects user data and keeps hackers out.",
        "description" => "Web Security Fundamentals is the practice of protecting websites and user data from online attacks by using strong passwords, encrypted HTTPS connections, and safe coding habits to block hackers from stealing information or breaking into the system.",
        "image" => "https://reputableimageblog.pages.dev/2026/images/web-security-basics/202630-web-security-basics.webp",
        "alt" => "Cybersecurity network image",
        "featured" => true,
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

// TASK 3
/*
// 3.1 Keep only Beginner courses
$beginnerCourses = array_filter(
    $featuredCourses,
    fn($course) => $course["category"]["Level"] === "Beginner"
);

// 3.2 Change every item into "Title (Length)"
$courseSummaries = array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $featuredCourses
);

// 3.3 Add everything into one total
$totalWeeks = array_reduce(
    $featuredCourses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
);
*/

// TASK 4 & TASK 5
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fullstack Learning | Student Resource Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Fullstack Learning</h1>
        <p>Don't stop learning </p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner-courses">Beginner Courses</a>
        <a href="#multimedia">Tutorials</a>
        <a href="#support">Support</a>
    </nav>

    <div class="page-layout">

         <main>

            <section id="home" class="card-box">
                <h2>Welcome to Our Learning Website</h2>
                <p>This platform helps third-semester students learn Fullstack development and basic Cybersecurity concepts for free. Explore structured modules, watch quick tutorials, and access helpful study guides.</p>
            </section>

           <!-- TASK 2: Loop through all courses -->
           <section id="courses" class="card-box">
                <h2>Available Courses</h2>
                <p>Select a module below to advance your technical skills:</p>

                <div class="course-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card <?= $course["featured"] ? "featured-course" : "" ?>">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><b><?= $course["lead"] ?></b> <?= $course["description"] ?></p>
                            <p><b>Level:</b> <?= $course["category"]["Level"] ?> | <b>Length:</b> <?= $course["category"]["Length"] ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TASK 3.1 / TASK 4: Beginner Courses Section -->
            <section id="beginner-courses" class="card-box">
                <h2>Beginner Courses</h2>
                <p>Start with these beginner-friendly modules:</p>

                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><b><?= $course["lead"] ?></b> <?= $course["description"] ?></p>
                            <p><b>Level:</b> <?= $course["category"]["Level"] ?> | <b>Length:</b> <?= $course["category"]["Length"] ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TASK 3.2 & 3.3 / TASK 4: Course at a Glance & Total Study Time -->
            <section id="course-glance" class="card-box">
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="multimedia" class="video">
                <h2>Multimedia Study Materials</h2>
                <p>Watch the quick intro video or listen to the study podcast while revising.</p>

                <div class="media-container">
                    <div class="media-item">
                        <h3>Video Tutorial: HTML BASICS</h3>
                        <video controls width="10%">
                            <source src="https://commons.wikimedia.org/wiki/Special:FilePath/Basic_Introduction_to_HTML.webm" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="media-item">
                        <h3>Audio Lecture: Password Security Tips</h3>
                        <audio controls>
                            <source src="https://commons.wikimedia.org/wiki/Special:FilePath/Lecture_17_-_Security_and_Privacy_(2019).webm" type="audio/webm">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                </div>
            </section>
        </main>

        <aside>
            <div id="support" class="sidebar-box">
                <h3>Student Support</h3>
                <p>Need help debugging your code? Email your lab instructor at <b>support@fullstacklearn.edu</b>.</p>
            </div>
        </aside>

    </div>

    <footer>
        <p>&copy; 2026 Fullstack Learning Platform</p>
    </footer>

</body>
</html>
