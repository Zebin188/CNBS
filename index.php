<?php
// Placeholder notices for frontend preview (will be replaced by MySQL query later)
$notices = [
    [
        'id' => 1,
        'category' => 'Maintenance',
        'date' => '17 Dec 2026',
        'title' => 'Water Supply Interruption Notice',
        'summary' => 'Scheduled tank cleaning for Block A and Block B this Saturday from 9:00 AM to 2:00 PM. Please store sufficient water in advance.',
        'author' => 'Facility Management',
        'priority' => 'Urgent'
    ],
    [
        'id' => 2,
        'category' => 'Community Event',
        'date' => '20 Dec 2026',
        'title' => 'Year-End Neighborhood Gotong-Royong',
        'summary' => 'Join fellow residents at the Community Hall courtyard this Sunday at 8:00 AM for our clean-up drive and light refreshments.',
        'author' => 'Residents Committee',
        'priority' => 'Normal'
    ],
    [
        'id' => 3,
        'category' => 'Security Alert',
        'date' => '16 Dec 2026',
        'title' => 'New Visitor QR Pass System',
        'summary' => 'All overnight guests must register via the guardhouse QR portal starting next week to improve gate entry speed and safety.',
        'author' => 'Security Office',
        'priority' => 'Important'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNBS | Community Notice Board System</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        :root {
            --navy-dark: #1c1a18;
            --navy: #292929;
            --green: #b67c3b;
            --green-hover: #967744;
            --bg-light: #faf7f2;
            --text-dark: #292929;
            --text-muted: #5c5349;
            --white: #ffffff;
            --border: #e6ddd0;
        }

 html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            background-color: var(--white);
            color: var(--text-dark);
        }

        .navbar {
            background-color: var(--navy-dark);
            border-bottom: 1px solid rgba(214, 183, 124, 0.25);
        }

        .brand-badge {
            background-color: var(--navy);
            color: #d6b77c;
            border: 1px solid rgba(214, 183, 124, 0.45);
        }

        .nav-links a:hover {
            color: #d6b77c;
        }

        .btn-green {
            background-color: #b67c3b;
            color: var(--white);
        }

        .btn-green:hover {
            background-color: #d6b77c;
            color: var(--navy-dark);
        }

        .btn-outline {
            border-color: #d6b77c;
            color: #d6b77c;
        }

        .btn-outline:hover {
            background-color: #d6b77c;
            color: var(--navy-dark);
        }

        .btn-white {
            background-color: var(--white);
            color: var(--navy-dark);
        }

        .btn-white:hover {
            background-color: #d6b77c;
            color: var(--navy-dark);
        }

        .hero {
            background: linear-gradient(135deg, #1c1a18 0%, #292929 55%, #3d3126 100%);
            color: var(--white);
        }

        .hero-tag {
            background-color: rgba(214, 183, 124, 0.16);
            color: #d6b77c;
            border-color: rgba(214, 183, 124, 0.45);
        }

        .hero p {
            color: #ebe3d5;
        }

        .section-eyebrow {
            color: #967744;
        }

        .section-eyebrow.light {
            color: #d6b77c;
        }

        .section-title,
        .section-header-row h2,
        .about-text h2,
        .contact-info h2,
        .contact-form h3,
        .cat-card h3,
        .notice-body h3 {
            color: var(--navy-dark);
        }

        .category-strip,
        .notices-section {
            background-color: var(--white);
        }

        .cat-card {
            display: block;
            color: inherit;
            text-decoration: none;
            background-color: var(--white);
            border-color: var(--border);
        }

        .cat-card:hover {
            border-color: #b67c3b;
        }

        .about-section,
        .contact-section {
            background-color: var(--bg-light);
        }

        .about-card-main {
            background-color: var(--navy);
            color: var(--white);
        }

        .about-card-main h3 {
            color: #d6b77c;
        }

        .about-card-main p {
            color: #ebe3d5;
        }

        .stat-badge {
            background-color: #b67c3b;
            color: var(--white);
            box-shadow: 0 8px 20px rgba(182, 124, 59, 0.3);
        }

        .check-list li::before {
            color: #967744;
        }

        .pill.active,
        .pill:hover {
            background-color: var(--navy-dark);
            color: #d6b77c;
            border-color: var(--navy-dark);
        }

        .notice-banner {
            background: linear-gradient(135deg, #292929 0%, #3d3126 100%);
        }

        .notice-priority {
            background-color: #b67c3b;
            color: var(--white);
        }

        .read-more {
            color: #967744;
        }

        .read-more:hover {
            color: #b67c3b;
        }

        .roles-band {
            background-color: var(--navy-dark);
            color: var(--white);
        }

        .role-card {
            background-color: var(--navy);
            border-color: rgba(214, 183, 124, 0.2);
        }

        .role-card.featured {
            background-color: #b67c3b;
            border-color: #d6b77c;
        }

        .role-avatar {
            background-color: rgba(214, 183, 124, 0.18);
            color: #d6b77c;
        }

        .role-card.featured .role-avatar {
            background-color: rgba(255, 255, 255, 0.22);
            color: var(--white);
        }

        .contact-form {
            background-color: var(--white);
            border-color: var(--border);
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: #b67c3b;
        }

        .footer {
            background-color: var(--navy-dark);
            color: #dfd6c7;
            border-top: 1px solid rgba(214, 183, 124, 0.2);
        }

        .footer-links a:hover {
            color: #d6b77c;
        }

        /* Mobile & In-App View Adjustments */
        @media (max-width: 850px) {
            .nav-links {
                display: none;
            }

            .about-grid,
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .hero {
                padding: 60px 0 80px;
            }

            .hero h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 540px) {
            .container {
                width: 92%;
            }

            .nav-flex {
                gap: 10px;
            }

            .brand-text {
                font-size: 0.92rem;
                line-height: 1.2;
            }

            .nav-actions {
                width: 100%;
                gap: 8px;
            }

            .nav-actions .btn {
                flex: 1;
                padding: 8px 12px;
                font-size: 0.88rem;
                text-align: center;
            }

            .hero {
                padding: 48px 0 68px;
            }

            .hero h1 {
                font-size: 1.65rem;
                overflow-wrap: anywhere;
            }

            .hero p {
                font-size: 0.96rem;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .hero-buttons .btn {
                width: 100%;
                text-align: center;
            }

            .section-title,
            .section-header-row h2,
            .about-text h2,
            .contact-info h2 {
                font-size: 1.5rem;
            }

            .category-grid,
            .notices-grid,
            .roles-grid {
                grid-template-columns: 1fr;
            }

            .about-card-main {
                padding: 28px 22px;
            }

            .stat-badge {
                margin-left: 12px;
                padding: 14px 16px;
                gap: 10px;
            }

            .contact-form {
                padding: 20px 16px;
            }

            .info-item {
                overflow-wrap: anywhere;
            }

            .footer-flex {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <header class="navbar">
        <div class="container nav-flex">
            <a href="index.php" class="brand">
                <span class="brand-badge">CNBS</span>
                <span class="brand-text">Community Notice Board</span>
            </a>
            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#categories">Categories</a>
                <a href="#about">About</a>
                <a href="notices.php">Notices</a>
                <a href="#roles">Team & Roles</a>
                <a href="#contact">Contact</a>
            </nav>
            <div class="nav-actions">
                <a href="login.php" class="btn btn-outline">Login</a>
                <a href="register.php" class="btn btn-green">Sign Up</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-overlay">
            <div class="container hero-content">
                <span class="hero-tag">Official Neighborhood Portal</span>
                <h1>Stay Connected With Every Community Update</h1>
                <p>Real-time announcements, maintenance alerts, local events, and resident discussions—organized in one transparent digital notice board.</p>
                <div class="hero-buttons">
                    <a href="notices.php" class="btn btn-green">Browse Latest Notices</a>
                    <a href="login.php" class="btn btn-white">Post an Announcement</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5-Box Category Strip -->
    <section id="categories" class="category-strip">
        <div class="container">
            <p class="section-eyebrow center">Quick Navigation</p>
            <h2 class="section-title center">What Types of Notices We Share</h2>
            <div class="category-grid">
                <a href="notices.php?category=General" class="cat-card">
                    <div class="cat-icon">📢</div>
                    <h3>General</h3>
                    <p>Daily circulars and management memos</p>
                </a>
                <a href="notices.php?category=Maintenance" class="cat-card">
                    <div class="cat-icon">🛠️</div>
                    <h3>Maintenance</h3>
                    <p>Utilities, lift repairs, and facility schedules</p>
                </a>
                <a href="notices.php?category=Community%20Event" class="cat-card">
                    <div class="cat-icon">🎉</div>
                    <h3>Events</h3>
                    <p>Gatherings, workshops, and town halls</p>
                </a>
                <a href="notices.php?category=Security" class="cat-card">
                    <div class="cat-icon">🛡️</div>
                    <h3>Security</h3>
                    <p>Safety advisories and visitor guidelines</p>
                </a>
                <a href="notices.php?category=Lost%20%26%20Found" class="cat-card">
                    <div class="cat-icon">🔍</div>
                    <h3>Lost & Found</h3>
                    <p>Report misplaced items around the area</p>
                </a>
            </div>
        </div>
    </section>

        <!-- Two-Column About Section with Green Stat Badge -->
    <section id="about" class="about-section">
        <div class="container about-grid">
            <div class="about-visual">
                <div class="about-card-main">
                    <h3>Digital Bulletin Hub</h3>
                    <p>No more missed paper flyers on lobby walls. Filter notices by urgency, comment on updates, and verify official posts immediately.</p>
                </div>
                <div class="stat-badge">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Instant Community Access</span>
                </div>
            </div>
            <div class="about-text">
                <span class="section-eyebrow">About CNBS</span>
                <h2>Built for Residents, Managers, and Committees</h2>
                <p>The Community Notice Board System replaces scattered chat messages and paper notices with a structured, searchable archive where every resident stays informed.</p>
                <ul class="check-list">
                    <li>Role-based posting for Admins, Managers, and Residents</li>
                    <li>Category & priority filtering for urgent alerts</li>
                    <li>Interactive resident comments and feedback threads</li>
                </ul>
                <a href="register.php" class="btn btn-green">Join Your Community</a>
            </div>
        </div>
    </section>

    <!-- 3-Column Latest Notices Section (Matches "Services" 3-card row) -->
    <section id="notices" class="notices-section">
        <div class="container">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Live Bulletin</span>
                    <h2>Latest Community Notices</h2>
                </div>
                <div class="filter-pills">
                    <button type="button" class="pill active" data-filter="all">All</button>
                    <button type="button" class="pill" data-filter="Urgent">Urgent</button>
                    <button type="button" class="pill" data-filter="Maintenance">Maintenance</button>
                    <button type="button" class="pill" data-filter="Community Event">Events</button>
                </div>
            </div>

            <div class="notices-grid">
                <?php foreach ($notices as $notice): ?>
                    <article
                        class="notice-card"
                        data-category="<?php echo htmlspecialchars($notice['category']); ?>"
                        data-priority="<?php echo htmlspecialchars($notice['priority']); ?>"
                    >
                        <div class="notice-banner">
                            <span class="notice-cat"><?php echo htmlspecialchars($notice['category']); ?></span>
                            <span class="notice-priority"><?php echo htmlspecialchars($notice['priority']); ?></span>
                        </div>
                        <div class="notice-body">
                            <span class="notice-date"><?php echo htmlspecialchars($notice['date']); ?> • By <?php echo htmlspecialchars($notice['author']); ?></span>
                            <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                            <p><?php echo htmlspecialchars($notice['summary']); ?></p>
                            <a href="notice-details.php?id=<?php echo (int) $notice['id']; ?>" class="read-more">Read Full Notice →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Dark Navy Roles Band (Matches dark navy staff section in reference) -->
    <section id="roles" class="roles-band">
        <div class="container">
            <span class="section-eyebrow light">How It Works</span>
            <h2 class="section-title light center">Community Access Roles</h2>
            <div class="roles-grid">
                <div class="role-card">
                    <div class="role-avatar">R</div>
                    <h3>Residents</h3>
                    <p>Read verified notices, filter announcements, bookmark important posts, and join discussions.</p>
                </div>
                <div class="role-card featured">
                    <div class="role-avatar">M</div>
                    <h3>Community Managers</h3>
                    <p>Publish maintenance schedules, approve resident submissions, and pin urgent alerts.</p>
                </div>
                <div class="role-card">
                    <div class="role-avatar">A</div>
                    <h3>System Admins</h3>
                    <p>Manage user accounts, moderate reported comments, and maintain system categories.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Quick Inquiry Band -->
    <section id="contact" class="contact-section">
        <div class="container contact-grid">
            <div class="contact-info">
                <span class="section-eyebrow">Need Assistance?</span>
                <h2>Contact Community Office</h2>
                <p>Have a question about an announcement or need help verifying your resident account? Reach out to our management desk.</p>
                <div class="info-item"><strong>Office Hours:</strong> Mon – Sat, 9:00 AM – 6:00 PM</div>
                <div class="info-item"><strong>Helpdesk Email:</strong> support@cnbs-community.local</div>
                <div class="info-item"><strong>Location:</strong> Block A Management Office, Ground Floor</div>
            </div>
            <form class="contact-form" action="#" method="POST">
                <h3>Send a Quick Message</h3>
                <input type="text" name="name" placeholder="Your Full Name" required>
                <input type="email" name="email" placeholder="Your Email Address" required>
                <textarea name="message" rows="4" placeholder="How can we help you?" required></textarea>
                <button type="submit" class="btn btn-green full-width">Submit Inquiry</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-flex">
            <p>&copy; <?php echo date('Y'); ?> Community Notice Board System (CNBS). All rights reserved.</p>
            <div class="footer-links">
                <a href="#home">Top</a>
                <a href="notices.php">Notices</a>
                <a href="login.php">Admin Portal</a>
            </div>
        </div>
    </footer>


    <script>
        // Filter the latest notice cards on the homepage.
        const homeFilterButtons = document.querySelectorAll(".filter-pills .pill");
        const homeNoticeCards = document.querySelectorAll("#notices .notice-card");

        homeFilterButtons.forEach(button => {
            button.addEventListener("click", () => {
                const selectedFilter = button.dataset.filter;

                homeFilterButtons.forEach(item => item.classList.remove("active"));
                button.classList.add("active");

                homeNoticeCards.forEach(card => {
                    const category = card.dataset.category;
                    const priority = card.dataset.priority;

                    let shouldShow = selectedFilter === "all";

                    if (selectedFilter === "Urgent") {
                        shouldShow = priority === "Urgent";
                    } else if (selectedFilter === "Maintenance" ||
                               selectedFilter === "Community Event") {
                        shouldShow = category === selectedFilter;
                    }

                    card.style.display = shouldShow ? "" : "none";
                });
            });
        });
    </script>

</body>
</html>