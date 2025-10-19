<?php
// Configuration
$site_title = "Patrick Leuterio - Portfolio";
$site_author = "Patrick Leuterio";
$current_year = date('Y');

// Handle contact form submission
$form_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    
    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Here you can add email functionality or save to database
        // For now, we'll just show a success message
        $form_message = '<p style="color: #007aff;">Thank you for your message! I\'ll get back to you soon.</p>';
        
        // Optional: Send email
        // $to = "your-email@example.com";
        // $subject = "Portfolio Contact from " . $name;
        // $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        // $headers = "From: $email";
        // mail($to, $subject, $body, $headers);
    } else {
        $form_message = '<p style="color: #ff3b30;">Please fill in all fields correctly.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $site_title; ?></title>
    <link rel="stylesheet" href="new version.css" />
</head>
<body>
    <header>
        <h1><?php echo $site_author; ?></h1>
        <button id="menuToggle" aria-label="Open navigation menu">&#9776;</button>
        <nav id="menuBar" class="hidden">
            <ul>
                <li><a href="#home" class="menu-link">Home</a></li>
                <li><a href="#about" class="menu-link">About</a></li>
                <li><a href="#projects" class="menu-link">Projects</a></li>
                <li><a href="#contact" class="menu-link">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main id="home">
        <!-- Profile Picture Section -->
        <section id="profile-picture" style="text-align: center; padding: 3rem 0;">
            <img src="Profile.jpg" alt="<?php echo $site_author; ?>" style="width: 300px; height: 300px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 1rem;">
        </section>

        <section id="about">
            <h2>About Me</h2>
            <p>
                Hi! I'm <?php echo $site_author; ?>, a passionate developer specializing in web development. I love building beautiful and functional web applications.
            </p>
        </section>

        <section id="projects">
            <h2>Projects</h2>
            <div class="project-list">
                <?php
                // Projects array - makes it easier to manage
                $projects = [
                    [
                        'title' => 'Geoffense',
                        'image' => 'robot.jpg',
                        'description' => 'A bluetooth powered mobile robot built to command the field where precision, control, and ingenuity collide.'
                    ],
                    [
                        'title' => 'School Records Automation System',
                        'image' => 'secondproject.jpg',
                        'description' => 'school records automation system designed, The front-end application is developed using C#, providing a user-friendly interface for school staff, while the back-end database is managed using MySQL.'
                    ]
                ];
                
                foreach ($projects as $project): ?>
                    <div class="project-card">
                        <img src="<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="project-img" />
                        <div>
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p><?php echo htmlspecialchars($project['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="resume">
            <h2>Resume</h2>
            <p>View my resume below or <a href="Resume.pdf" target="_blank" download>download it here</a>.</p>
            <h3>Resume Preview</h3>
            <iframe src="Resume.pdf" class="pdf-viewer"></iframe>
        </section>

        <section id="contact">
            <h2>Contact Me</h2>
            <form id="contactForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required />
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required />
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>
                
                <button type="submit" name="contact_submit">Send</button>
            </form>
            <div id="formMessage"><?php echo $form_message; ?></div>
        </section>

        <!-- Student ID Card Section -->
        <section id="student-id-card" style="margin: 2rem auto;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Student ID</h2>
            <div class="studentID">
                <div class="id-container">
                    <div class="frontid">
                        <div class="top">
                            <img src="https://upload.wikimedia.org/wikipedia/en/1/1f/Systems_Technology_Institute.png" alt="STI" class="stilogo">
                        </div>
                        <div class="idetails">
                            <h2 class="school">STI West Negros University</h2>
                            <img class="photo" src="https://i.pinimg.com/736x/f5/06/44/f5064470ec7296d840bbfd970e9e024b.jpg" alt="Student Photo">
                            <p class="studinfo" id="surname">Leuterio</p>
                            <p class="studinfo" id="firstname">Patrick Denyl B.</p>
                            <p class="studinfo" id="course">BS in Information Technology</p>
                        </div>
                    </div>
                    <div class="backid">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS4KROwZFl-yktpdSuLS0R2atjbrS2jEHqU1g&s" alt="tun" class="pic">
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo $current_year; ?> Patrick Langto</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>