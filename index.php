<?php 
require_once'functions.php';

$featuredCourses = [
  [ "title" => "Web Development Basics",
    "description" => "Learn HTML and CSS to build responsive websites from scratch.",
    "image" => "images/webDevelopment.jpg",
    "alt" => "Browser window showing HTML tags and a colourful webpage layout",
    "category" => [
      "Level" => "Beginner",
      "Length" => "6 weeks" ]
    ],
    
    [
      "title" => "Intro to Data Science",
      "description" => "Understand data, charts and the basics of Python for analysis.",
      "image" => "images/dataScience.jpg",
      "alt" => "Bar chart and line graph representing data analysis",
      "category" => [
         "Level" => "Intermediate",
         "Length" => "8 weeks" ]  
  ],

  [
      "title" => "Computer Networks",
      "description" => "Explore how devices communicate, from IP addresses to the internet.",
      "image" => "images/networking.jpg",
      "alt" => "Network diagram with computers connected through a central router",
      "category" => [
         "Level" => "Beginner",
         "Length" => "5 weeks" ]  
  ],  

  [
      "title" => "Database Fundamentals",
      "description" => "Design tables, write SQL queries and learn how data is stored.",
      "image" => "images/database.png",
      "alt" => "Stacked database cylinders connected by arrows",
      "category" => [
         "Level" => "Intermediate",
         "Length" => "7 weeks" ]  
  ] 

  
];



 $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

 $courseSummaries = getCourseSummaries($featuredCourses);

 $totalWeeks = getTotalWeeks($featuredCourses);

 $duration = formatDuration($totalWeeks); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="myVirtualTeacher- a student learning resource platform with courses, study materials, videos and audio lessons.">
  <title>Myvirtualteacher | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  
<header class="site-header">
  <a href="#home" class="brand">
    <img src="images/mylogo.png" alt="MyVirtualTeacher logo" class="brand-logo">
  </a>

  <nav class="main-nav" aria-label="Main navigation">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#materials">Study Materials</a></li>
      <li><a href="#media">Media Lab</a></li>
      <li><a href="#announcements">Announcements</a></li>
      <li><a href="#contact">Contact</a></li>
      <li class="nav-login-item"><a href="#" class="nav-login">Login</a></li>
      <li><a href="#" class="nav-register">Register</a></li>
    </ul>
  </nav>
</header>

  <div class="page-layout">

    <main>
      <section id="home" class="main">
        <div class="main-text">
          <h2>Welcome to your learning hub</h2>
          <p>
            Myvirtualteacher brings courses, notes, tutorials, videos and audio lessons together in one place,
            so every student can study at their own pace, on any device.
          </p>
          <p>
            Pick a course below, download the study materials, or jump into the Media Lab to watch and listen.
          </p>
          <a href="#courses" class="btn">Explore Courses</a>
          <a href="#materials" class="btn btn-outline">Study Materials</a>
        </div>
        <img src="images/mainImg.jpeg" alt="Illustration of a student studying with a laptop, books and a lamp" class="main-img">
      </section>

        <section id="courses">
          <h2>Featured Courses</h2>
          <p>Beginner-friendly courses designed for first and second year students.</p>
          <div class="card-group">
            <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
             <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"]?></p>
                <ul class="meta">
                  <li><?= $course["category"]["Length"] ?></li>
                  <li><?= $course["category"]["Level"] ?></li>
                </ul>
                <a href="#materials">View materials &rarr;</a>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="beginner">
          <h2>Beginner Courses</h2>
          <p>Start here if you are new to the subject.</p>
          <div class="card-group">
           <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
             <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"]?></p>
                <ul class="meta">
                  <li><?= $course["category"]["Length"] ?></li>
                  <li><?= $course["category"]["Level"] ?></li>
                </ul>
                <a href="#materials">View materials &rarr;</a>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section>
          <h2>Course Summaries</h2>
          <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time:<?= $duration ?></p>
        </section>



      <section id="materials">
        <h2>Study Materials</h2>
        <p>Handy resources to support your learning. Pick a category to get started.</p>

        <div class="materials-grid">
          <article class="material featured">
            <h3>Week-by-Week Study Planner</h3>
            <p>A printable planner that helps you split your semester into small, achievable weekly goals.</p>
            <ul>
              <li>Weekly goal sheet</li>
              <li>Revision checklist</li>
              <li>Exam countdown tracker</li>
            </ul>
            <a href="#materials">Download planner</a>
          </article>

          <article class="material">
            <h3>Lecture Notes</h3>
            <p>Summarised notes for every course module.</p>
            <a href="#materials">Browse notes</a>
          </article>

          <article class="material">
            <h3>Practice Questions</h3>
            <p>Test yourself with quizzes and past questions.</p>
            <a href="#materials">Start practising</a>
          </article>

          <article class="material">
            <h3>Cheat Sheets</h3>
            <p>One-page quick references for HTML, CSS and SQL.</p>
            <a href="#materials">View sheets</a>
          </article>

          <article class="material">
            <h3>Recommended Reading</h3>
            <p>Free books and articles chosen by teachers.</p>
            <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a>
          </article>

          <article class="material wide">
            <h3>Useful External Resources</h3>
            <ol>
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a> &ndash; quick tutorials and examples</li>
              <li><a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">MDN Learn Web Development</a> &ndash; in-depth guides</li>
              <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp</a> &ndash; free coding lessons</li>
            </ol>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Media Lab</h2>
        <p>Watch, listen and learn with our multimedia lessons.</p>

        <div class="media-grid">
          <figure class="media-item">
            <img src="images/effectiveStudy.png" alt="Infographic with four study tips: plan, focus, practice and rest">
            <figcaption>Figure 1: The four habits of effective students: plan, focus, practice and rest.</figcaption>
          </figure>

          <figure class="media-item">
            <video controls preload="metadata" poster="images/video-poster.svg" width="640">
              <source src="media/lessons.mp4" type="video/mp4">
              Your browser does not support the HTML5 video element.
            </video>
            <figcaption>Video lesson: Introduction to how a website is built.</figcaption>
          </figure>

          <figure class="media-item">
            <audio controls preload="metadata">
              <source src="media/audio.mp3" type="audio/mpeg">
              Your browser does not support the HTML5 audio element.
            </audio>
            <figcaption>Audio lesson: Study Tips Podcast, episode 1.</figcaption>
          </figure>
        </div>
      </section>

      <section id="announcements">
        <h2>Announcements</h2>
        <article class="announcement">
          <h3>New Module Released: CSS Grid &amp; Flexbox</h3>
          <p class="date">Posted: 25 November 2026</p>
          <p>The Web Development Basics course now includes a hands-on module on modern CSS layouts.</p>
        </article>
        <article class="announcement">
          <h3>Mid-Semester Revision Week</h3>
          <p class="date">Posted: 20 November 2026</p>
          <p>Extra revision sessions and practice quizzes will be available throughout the week.</p>
        </article>
      </section>

    </main>

    <aside class="sidebar">
      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All Courses</a></li>
          <li><a href="#materials">Study Materials</a></li>
          <li><a href="#media">Video &amp; Audio</a></li>
          <li><a href="#announcements">Latest News</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Upcoming Deadlines</h2>
        <ul>
          <li><strong>Dec 5:</strong> HTML &amp; CSS assignment</li>
          <li><strong>Dec 12:</strong> Database quiz</li>
          <li><strong>Dec 20:</strong> Networks project</li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Study Tip of the Day</h2>
        <p>Study in short 25-minute sessions followed by a 5-minute break. Small, focused blocks beat long, tiring ones.</p>
      </section>
    </aside>

  </div>

  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>MyVirtualTeacher</h2>
        <p>A simple learning platform built for the students.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Study Materials</a></li>
          <li><a href="#media">Media Lab</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <address>
          Pokhara, Nepal<br>
          <a href="mailto:thapabachan123@gmail.com">thapabachan123@gmail.com</a>
        </address>
      </section>
    </div>
    <p class="copyright">&copy; 2026 myVirtualTeacher. Built by Bachan Thapa.</p>
  </footer>

</body>
</html>


