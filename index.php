<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT MainID, MainTitle, MainDescription, MainImage
     FROM course
     ORDER BY courseID DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<section class="resource-grid">
<?php if (!$rows): ?>
    <p>No records found.</p>
<?php endif; ?>

<?php foreach ($rows as $row): ?>
    <article class="card">
        <?php if (!empty($row['MainImage'])): ?>
            <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="">
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['MainTitle']) ?></h3>
        <p><?= htmlspecialchars($row['MainDescription'] ?? '') ?></p>
    </article>
<?php endforeach; ?>
</section>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn with Fun</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learn with Fun</h1>
        <p>Your platform for learning new skills</p>
    </header>

    <section id="featured">

        <h2>Featured Courses</h2>

        <div class="cards">

            <?php foreach ($featuredCourses as $course): ?>

                <article>
                    <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                    <h3><?= $course['title'] ?></h3>
                    <p><?= $course['description'] ?></p>
                    <p>Level: <?= $course['category']['Level'] ?></p>
                    <p>Length: <?= $course['category']['Length'] ?></p>
                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section id="beginner">

        <h2>Beginner Courses</h2>

        <div class="cards">

            <?php foreach ($beginnerCourses as $course): ?>

                <article>
                    <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                    <h3><?= $course['title'] ?></h3>
                    <p><?= $course['description'] ?></p>
                    <p>Level: <?= $course['category']['Level'] ?></p>
                    <p>Length: <?= $course['category']['Length'] ?></p>
                </article>

            <?php endforeach; ?>

        </div>

    </section>stZZzDSAwYY634

    <section id="course-glance">

        <h2>Course at a Glance</h2>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= $summary ?></li>

            <?php endforeach; ?>

        </ul>

    </section>

    <section id="total-time">

        <h2>Total Study Time</h2>

        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>

    </section>

    <footer>
        <p>&copy; 2026 Learn with Fun. All rights reserved.</p>
    </footer>

</body>

</html>
