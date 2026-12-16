
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNBS | Community Notice Board System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="logo">
            <span class="logo-icon">C</span>
            <span>CNBS</span>
        </div>

        <nav>
            <a href="index.php" class="active">Home</a>
            <a href="#categories">Categories</a>
            <a href="#notices">Notices</a>
            <a href="#about">About</a>
        </nav>

        <div class="nav-buttons">
            <a href="pages/login.php" class="login-btn">Login</a>
            <a href="pages/register.php" class="register-btn">Register</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <span class="welcome-tag">YOUR COMMUNITY, CONNECTED</span>

            <h1>Stay Informed.<br>
                <span>Stay Connected.</span>
            </h1>

            <p>
                Discover important announcements, upcoming events,
                community updates and notices all in one place.
            </p>

            <div class="hero-buttons">
                <a href="#notices" class="primary-btn">Explore Notices →</a>
                <a href="pages/register.php" class="secondary-btn">Join Our Community</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section" id="categories">
        <div class="section-heading">
            <span class="small-heading">EXPLORE</span>
            <h2>Browse Categories</h2>
            <p>Find the information that matters to you.</p>
        </div>

        <div class="category-grid">

            <div class="category-card">
                <div class="category-icon">📅</div>
                <h3>Events</h3>
                <p>Community activities and upcoming events.</p>
            </div>

            <div class="category-card">
                <div class="category-icon">🚨</div>
                <h3>Emergencies</h3>
                <p>Important alerts and urgent announcements.</p>
            </div>

            <div class="category-card">
                <div class="category-icon">🔧</div>
                <h3>Maintenance</h3>
                <p>Facilities, repairs and maintenance updates.</p>
            </div>

            <div class="category-card">
                <div class="category-icon">📢</div>
                <h3>General</h3>
                <p>General news and community information.</p>
            </div>

        </div>
    </section>

    <!-- Latest Notices Section -->
    <section class="section notices-section" id="notices">
        <div class="section-heading">
            <span class="small-heading">LATEST UPDATES</span>
            <h2>Recent Notices</h2>
            <p>Stay updated with the latest community announcements.</p>
        </div>

        <div class="notice-grid">

            <article class="notice-card">
                <span class="notice-category event">Events</span>
                <h3>Annual Community Gathering</h3>
                <p>Join us for our upcoming community gathering and activities.</p>
                <div class="notice-footer">
                    <span>📅 17 December 2026</span>
                    <a href="pages/notices.php">Read More →</a>
                </div>
            </article>

            <article class="notice-card">
                <span class="notice-category emergency">Emergency</span>
                <h3>Important Safety Announcement</h3>
                <p>Please follow the latest safety guidelines and announcements.</p>
                <div class="notice-footer">
                    <span>📅 16 December 2026</span>
                    <a href="pages/notices.php">Read More →</a>
                </div>
            </article>

            <article class="notice-card">
                <span class="notice-category maintenance">Maintenance</span>
                <h3>Facility Maintenance Update</h3>
                <p>Some community facilities may be temporarily unavailable.</p>
                <div class="notice-footer">
                    <span>📅 15 December 2026</span>
                    <a href="pages/notices.php">Read More →</a>
                </div>
            </article>

        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div>
            <span class="small-heading">ABOUT CNBS</span>
            <h2>One Platform. All Community Updates.</h2>
            <p>
                The Community Notice Board System provides a central
                platform for sharing announcements, managing notices
                and keeping community members informed.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <h3>CNBS</h3>
        <p>Connecting Communities Through Information.</p>
        <p class="copyright">© 2026 Community Notice Board System. All rights reserved.</p>
    </footer>

</body>
</html>
