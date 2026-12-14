<?php
require_once 'functions.php';

// Task 2: one array, each course is its own array with the same keys.
// "category" is itself an array holding the Level and the Length.
$featuredCourses = [
    [
        "title"       => "Java",
        "description" => "Classes, objects, inheritance and the basics of object-oriented programming.",
        "image"       => "images/java.svg",
        "alt"         => "A Java Hello program inside a code editor window",
        "link"        => "https://drive.google.com/file/d/1Imr7uJFcZSSFRUgj9vwH16uboePolKVo/view?usp=sharing",
        "category"    => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title"       => "Python",
        "description" => "Variables, loops, functions and data structures with short examples.",
        "image"       => "images/python.svg",
        "alt"         => "A Python greet function inside a code editor window",
        "link"        => "https://drive.google.com/file/d/1ihWm2LYUIie4XTJHtIFlaZARtnQ0SnBc/view?usp=sharing",
        "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title"       => "AI Engineer",
        "description" => "An introduction to machine learning, model training and evaluation.",
        "image"       => "images/ai.svg",
        "alt"         => "Machine learning code that trains and evaluates a model",
        "link"        => "https://drive.google.com/file/d/1XmzmR84YfHptB2lfGNN2C-lDL-eaMgvX/view?usp=sharing",
        "category"    => ["Level" => "Advanced", "Length" => "10 weeks"]
    ],
    [
        "title"       => "HTML & CSS",
        "description" => "Page structure, semantic tags, Flexbox, Grid and responsive design.",
        "image"       => "images/web.svg",
        "alt"         => "HTML and CSS code showing a heading, a grid card and a flex navigation",
        "link"        => "https://drive.google.com/file/d/1W_BH4flx2XrVZN_9TlOeuP-m6qW6WDKm/view?usp=sharing",
        "category"    => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title"       => "JavaScript",
        "description" => "Functions, the DOM and events to make web pages interactive.",
        "image"       => "images/js.svg",
        "alt"         => "A JavaScript arrow function that adds two numbers",
        "link"        => "https://drive.google.com/file/d/1te4uxhAxIgQK4QNj12oIdatcMEcxl0sN/view?usp=sharing",
        "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ]
];

// Task 3 + 4: built-in array functions, wrapped in our own functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");   // array_filter
$courseSummaries = getCourseSummaries($featuredCourses);              // array_map
$totalWeeks      = getTotalWeeks($featuredCourses);                   // array_reduce
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sikshya Hub: free notes, tutorials and media for students learning Java, Python, AI, HTML, CSS and JavaScript.">
  <title>Sikshya Hub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="site-header">
    <div class="brand">
      <span class="brand-mark" aria-hidden="true">शि</span>
      <div>
        <h1>Sikshya Hub</h1>
        <p class="tagline">Notes, tutorials and media for every student</p>
      </div>
    </div>

    <!-- ===== NAVIGATION (Flexbox) ===== -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#learn">Learn Java &amp; Python</a></li>
        <li><a href="#study-guides">Study Guides</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== PAGE LAYOUT (Grid: main + sidebar) ===== -->
  <div class="page-layout">

    <main>

      <!-- Hero -->
      <section id="home" class="hero">
        <div class="hero-text">
          <h2>Learn to code, one clear note at a time</h2>
          <p>Sikshya Hub collects course notes, study guides and short media lessons in one place. It is built for first-year students who want to learn Java, Python, web development and AI engineering.</p>
          <p><a class="btn" href="#courses">Browse courses</a> <a class="btn btn-light" href="#study-guides">Read study guides</a></p>
        </div>
        <figure class="hero-figure">
          <img src="images/students.png" alt="Four smiling students studying together around a laptop and notebooks in a bright campus lounge" width="862" height="397">
          <figcaption>Learning is better together: study, share notes and help each other.</figcaption>
        </figure>
      </section>

      <!-- Courses (Grid cards) -->
      <section id="courses">
        <h2>Course notes</h2>
        <p class="section-intro">Each card opens the full notes in Google Drive. Pick a course and start reading.</p>

        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a class="card-link" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Open <?= htmlspecialchars($course["title"]) ?> notes</a>
            </div>
          </article>
          <?php endforeach; ?>

          <article class="card card-wide">
            <div class="card-body">
              <h3>More courses coming soon</h3>
              <p>Databases, Git and GitHub, data structures and networking notes will be added each week. Check the announcements to see what is new.</p>
              <a class="card-link" href="#announcements">See announcements</a>
            </div>
          </article>
        </div>
      </section>

      <!-- Beginner courses (array_filter) -->
      <section id="beginner">
        <h2>Beginner courses</h2>
        <p class="section-intro">New to programming? Start with these courses. They are made for first-year students.</p>
        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a class="card-link" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Open <?= htmlspecialchars($course["title"]) ?> notes</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map) + total study time (array_reduce) -->
      <section id="at-a-glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <!-- Study guides -->
      <section id="study-guides">
        <h2>Study guides</h2>
        <div class="guide-row">
          <article class="guide">
            <h3>How to learn programming</h3>
            <ol>
              <li>Read one small concept.</li>
              <li>Type the example yourself. Do not copy and paste.</li>
              <li>Change it and break it on purpose.</li>
              <li>Fix the error and explain why it happened.</li>
              <li>Build a tiny project using what you learned.</li>
            </ol>
          </article>

          <article class="guide">
            <h3>Weekly study plan</h3>
            <ul>
              <li><strong>Mon and Tue:</strong> new concept and examples</li>
              <li><strong>Wed and Thu:</strong> practice exercises</li>
              <li><strong>Fri:</strong> mini project</li>
              <li><strong>Sat:</strong> revise weak topics</li>
              <li><strong>Sun:</strong> rest</li>
            </ul>
          </article>

          <article class="guide">
            <h3>Free tools you need</h3>
            <ul>
              <li><a href="https://code.visualstudio.com/" target="_blank" rel="noopener">Visual Studio Code</a> for writing code</li>
              <li><a href="https://www.python.org/downloads/" target="_blank" rel="noopener">Python</a> installer</li>
              <li><a href="https://www.oracle.com/java/technologies/downloads/" target="_blank" rel="noopener">Java JDK</a> download</li>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a> for HTML, CSS and JS</li>
            </ul>
          </article>
        </div>
      </section>

      <!-- Media -->
      <section id="media">
        <h2>Watch &amp; listen</h2>
        <p class="section-intro">A short welcome video, a calm audio track for focus, and a picture of a good study setup.</p>

        <div class="media-grid">
          <figure class="media-video">
            <video controls preload="metadata" width="1280" height="720">
              <source src="media/welcome.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video: A presenter welcomes students to Sikshya Hub (10 seconds).</figcaption>
          </figure>

          <figure class="media-audio">
            <img src="images/study-desk.svg" alt="A laptop showing code on a wooden desk with a plant and a mug">
            <figcaption>A tidy desk helps you focus. Press play to hear a short focus tune.</figcaption>
            <audio controls preload="none">
              <source src="media/focus-tone.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </figure>
        </div>
      </section>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
      <section id="announcements" class="side-box">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 1:</strong> Student Learning Resource Platform workshop is due.</li>
          <li><strong>New:</strong> AI Engineer notes are now online.</li>
          <li><strong>Reminder:</strong> Deploy your site to the BIC server with <code>scp</code>.</li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#study-guides">Study guides</a></li>
          <li><a href="#media">Video &amp; audio</a></li>
          <li><a href="https://fullstack.bicnepal.edu.np/guide" target="_blank" rel="noopener">BIC student guide</a></li>
        </ul>
      </section>

      <section class="side-box tip">
        <h2>Tip of the day</h2>
        <p>Read error messages slowly. They usually tell you the exact line and the reason.</p>
      </section>
    </aside>

  </div>

  <!-- ===== LEARN JAVA & PYTHON (Grid) ===== -->
  <section id="learn" class="learn-section">
    <div class="learn-inner">
      <h2>Learn Java and Python</h2>
      <p>Start with the two most popular languages for first-year computer science students. Read our notes first, then practise with the official tutorials.</p>

      <div class="learn-grid">
        <article class="learn-card learn-java">
          <h3>Learn Java</h3>
          <p>Build a strong base in object-oriented programming.</p>
          <ul>
            <li><a href="https://drive.google.com/file/d/1Imr7uJFcZSSFRUgj9vwH16uboePolKVo/view?usp=sharing" target="_blank" rel="noopener">Sikshya Hub Java notes</a></li>
            <li><a href="https://dev.java/learn/" target="_blank" rel="noopener">Official Java tutorials (dev.java)</a></li>
          </ul>
          <a class="btn" href="https://drive.google.com/file/d/1Imr7uJFcZSSFRUgj9vwH16uboePolKVo/view?usp=sharing" target="_blank" rel="noopener">Start learning Java</a>
        </article>

        <article class="learn-card learn-python">
          <h3>Learn Python</h3>
          <p>Write clear, short programs and explore data and AI.</p>
          <ul>
            <li><a href="https://drive.google.com/file/d/1ihWm2LYUIie4XTJHtIFlaZARtnQ0SnBc/view?usp=sharing" target="_blank" rel="noopener">Sikshya Hub Python notes</a></li>
            <li><a href="https://docs.python.org/3/tutorial/" target="_blank" rel="noopener">Official Python tutorial</a></li>
          </ul>
          <a class="btn" href="https://drive.google.com/file/d/1ihWm2LYUIie4XTJHtIFlaZARtnQ0SnBc/view?usp=sharing" target="_blank" rel="noopener">Start learning Python</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER (Grid) ===== -->
  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section class="footer-about">
        <h2>Sikshya Hub</h2>
        <p>A student learning resource platform made for the Week 1 workshop using only HTML and CSS.</p>
      </section>
      <section>
        <h3>Courses</h3>
        <ul>
          <li><a href="#learn">Java</a></li>
          <li><a href="#learn">Python</a></li>
          <li><a href="#courses">AI Engineer</a></li>
          <li><a href="#courses">HTML &amp; CSS</a></li>
          <li><a href="#courses">JavaScript</a></li>
        </ul>
      </section>
      <section>
        <h3>Contact</h3>
        <address>
          Janakpur, Madhesh, Nepal<br>
          <a href="mailto:hello@sikshyahub.example">hello@sikshyahub.example</a>
        </address>
      </section>
    </div>
    <p class="copyright">&copy; 2026 Sikshya Hub. Made for learning.</p>
  </footer>

</body>
</html>
