<?php
  // Load the reusable functions (only once, even if included again)
  require_once 'functions.php';

  // Task 2: all course data lives in one array. Each course is its own array.
  // "Length" is the number of weeks.
  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn the basics of HTML, CSS and how websites are made.",
      "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
      "alt" => "Laptop showing a programming workspace",
      "link" => "https://www.w3schools.com/html/",
      "category" => [
        "Name" => "Programming",
        "Level" => "Beginner",
        "Length" => 6
      ]
    ],
    [
      "title" => "Mathematics",
      "description" => "Practice important mathematical concepts and solve problems.",
      "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600",
      "alt" => "Mathematical equations written on a board",
      "link" => "https://www.khanacademy.org/math",
      "category" => [
        "Name" => "Science",
        "Level" => "Intermediate",
        "Length" => 8
      ]
    ],
    [
      "title" => "Study Skills",
      "description" => "Improve your time management and develop better study habits.",
      "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=600",
      "alt" => "Open books and study materials on a table",
      "link" => "https://www.khanacademy.org/",
      "category" => [
        "Name" => "Skills",
        "Level" => "Beginner",
        "Length" => 1
      ]
    ],
    [
      "title" => "Computer Science Basics",
      "description" => "Understand algorithms, data and how computers solve problems.",
      "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600",
      "alt" => "Laptop with code on the screen",
      "link" => "https://www.geeksforgeeks.org/",
      "category" => [
        "Name" => "Programming",
        "Level" => "Advanced",
        "Length" => 10
      ]
    ]
  ];

  // Task 3 / 4: use the functions to build the extra features
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub - Student Learning Platform</title>

    <!-- Connecting CSS file -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header section -->
    <header>

        <div class="logo">
            <h1>StudyHub</h1>
            <p>Your learning partner</p>
        </div>

        <!-- Navigation menu -->
        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>

    </header>


    <!-- Welcome section -->
    <section class="welcome" id="home">

        <div class="welcome-text">

            <h2>Welcome to StudyHub!</h2>

            <p>
                Learn new things, improve your skills and
                make your study time easier.
            </p>

            <a href="#courses" class="main-button">
                Explore Courses
            </a>

        </div>

        <img src="https://img.magnific.com/free-photo/group-kids-studying-school_1303-26845.jpg?semt=ais_hybrid&w=740&q=80"
             alt="Student studying and writing notes at a desk">

    </section>


    <!-- Main content and sidebar layout -->
    <div class="page-layout">

        <!-- Main content -->
        <main>

            <!-- Courses section: cards are printed with a foreach loop -->
            <section id="courses">

                <h2 class="section-title">Popular Courses</h2>

                <p class="section-description">
                    Choose a subject and start learning.
                </p>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="card-content">

                            <span class="tag"><?= htmlspecialchars($course["category"]["Name"]) ?></span>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <p class="course-meta">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                &middot;
                                <?= formatDuration($course["category"]["Length"]) ?>
                            </p>

                            <a href="<?= htmlspecialchars($course["link"]) ?>"
                               target="_blank">
                                Start Learning
                            </a>

                        </div>

                    </article>
                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Task 3.1: only the Beginner courses -->
            <section id="beginner">

                <h2 class="section-title">Beginner Courses</h2>

                <p class="section-description">
                    New to a subject? Start with these.
                </p>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="card-content">

                            <span class="tag"><?= htmlspecialchars($course["category"]["Name"]) ?></span>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <p class="course-meta">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                &middot;
                                <?= formatDuration($course["category"]["Length"]) ?>
                            </p>

                            <a href="<?= htmlspecialchars($course["link"]) ?>"
                               target="_blank">
                                Start Learning
                            </a>

                        </div>

                    </article>
                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Task 3.2 and 3.3: course summaries and total study time -->
            <section id="glance" class="resources">

                <h2 class="section-title">Course at a glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

                <p class="total-time"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>

            </section>


            <!-- Learning resources section -->
            <section id="resources" class="resources">

                <h2 class="section-title">Learning Resources</h2>

                <p>
                    Here are some useful resources that students
                    can use for their studies.
                </p>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/"
                           target="_blank">
                            W3Schools - Web development tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/"
                           target="_blank">
                            Khan Academy - Free lessons
                        </a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/"
                           target="_blank">
                            Coursera - Online courses
                        </a>
                    </li>

                    <li>
                        <a href="https://www.geeksforgeeks.org/"
                           target="_blank">
                            GeeksforGeeks - Computer science topics
                        </a>
                    </li>

                </ul>

            </section>


            <!-- Study tip section -->
            <section class="study-tip">

                <h2 class="section-title">Study Tip of the Day</h2>

                <!-- Figure and caption -->
                <figure>

                    <img src="https://www.wakefit.co/blog/wp-content/uploads/2022/01/Notes-min.jpg"
                         alt="Books arranged on a library shelf">

                    <figcaption>
                        Reading a little every day can help you
                        build a good learning habit.
                    </figcaption>

                </figure>

            </section>


            <!-- Video and audio section -->
            <section id="media" class="media-section">

                <h2 class="section-title">Learning Media</h2>


                <!-- Video -->
                <div class="media-box">

                    <h3>Watch a Learning Video</h3>

                    <p>
                        This is a sample video player.
                        Press play to watch the video.
                    </p>

                    <video controls width="100%">

                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">

                        Your browser does not support the video element.

                    </video>

                </div>


                <!-- Audio -->
                <div class="media-box">

                    <h3>Listen and Learn English</h3>
                    <p>Listen to the English pronunciation and practice speaking.</p>

                    <audio controls>
                        <source src="https://english4today.com/wp-content/uploads/1.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>

                </div>

            </section>

        </main>


        <!-- Sidebar -->
        <aside>

            <!-- Announcements -->
            <div class="side-box">

                <h2>Announcements</h2>

                <ul>
                    <li>New study materials are available.</li>
                    <li>Keep checking for course updates.</li>
                    <li>Make time for daily revision.</li>
                </ul>

            </div>


            <!-- Study schedule -->
            <div class="side-box">

                <h2>Study Schedule</h2>

                <p><strong>Sunday:</strong> Web Development</p>

                <p><strong>Monday:</strong> Mathematics</p>

                <p><strong>Tuesday:</strong> Study Skills</p>

                <p><strong>Wednesday:</strong> Revision</p>

            </div>


            <!-- Message -->
            <div class="side-box">

                <h2>Quick Message</h2>

                <p>
                    Small progress every day can lead to big results.
                    Keep learning!
                </p>

            </div>

        </aside>

    </div>


    <!-- About section -->
    <section id="about" class="about-section">

        <h2>About StudyHub</h2>

        <p>
            StudyHub is a simple learning resource website made to
            help students find useful courses, study materials and
            learning resources in one place.
        </p>

    </section>


    <!-- Footer -->
    <footer>

        <p>
            &copy; 2026 StudyHub. Created for the Week 2 Workshop.
        </p>

        <p>
            Keep learning and keep growing!
        </p>

    </footer>

</body>
</html>
