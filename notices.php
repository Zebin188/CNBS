
<?php
// Sample notices for frontend preview.
// These will later be retrieved from the MySQL database.

$notices = [
    [
        'id' => 1,
        'category' => 'Maintenance',
        'priority' => 'Urgent',
        'date' => '17 December 2026',
        'title' => 'Water Supply Interruption Notice',
        'author' => 'Facility Management',
        'summary' => 'Scheduled tank cleaning for Block A and Block B this Saturday from 9:00 AM to 2:00 PM. Please store sufficient water in advance.'
    ],
    [
        'id' => 2,
        'category' => 'Community Event',
        'priority' => 'Normal',
        'date' => '20 December 2026',
        'title' => 'Year-End Neighborhood Gotong-Royong',
        'author' => 'Residents Committee',
        'summary' => 'Join fellow residents at the Community Hall courtyard this Sunday at 8:00 AM for our clean-up drive and light refreshments.'
    ],
    [
        'id' => 3,
        'category' => 'Security',
        'priority' => 'Important',
        'date' => '16 December 2026',
        'title' => 'New Visitor QR Pass System',
        'author' => 'Security Office',
        'summary' => 'All overnight guests must register via the guardhouse QR portal starting next week to improve gate entry speed and safety.'
    ],
    [
        'id' => 4,
        'category' => 'General',
        'priority' => 'Normal',
        'date' => '15 December 2026',
        'title' => 'Community Office Holiday Schedule',
        'author' => 'Community Management',
        'summary' => 'Please take note of the revised operating hours of the community management office during the holiday season.'
    ],
    [
        'id' => 5,
        'category' => 'Maintenance',
        'priority' => 'Important',
        'date' => '14 December 2026',
        'title' => 'Lift Maintenance Announcement',
        'author' => 'Facility Management',
        'summary' => 'Routine lift maintenance will be carried out in Block C. Residents are advised to use the alternative lift during this period.'
    ],
    [
        'id' => 6,
        'category' => 'Community Event',
        'priority' => 'Normal',
        'date' => '12 December 2026',
        'title' => 'Weekend Community Sports Day',
        'author' => 'Residents Committee',
        'summary' => 'Residents are invited to participate in friendly sports activities at the community recreation area.'
    ]
];
// Read and validate the category passed from the homepage.
// Only categories in this list can be selected through the URL.
$allowedCategories = ['General', 'Maintenance', 'Community Event', 'Security', 'Lost & Found'];
$selectedCategory = trim($_GET['category'] ?? '');

if (!in_array($selectedCategory, $allowedCategories, true)) {
    $selectedCategory = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Notices | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e5e6e8;
            color: #303030;
        }

        .navbar {
            background: #292929;
            padding: 18px 6%;
        }

        .nav-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            color: #d6b77c;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 23px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #d6b77c;
        }

        .page-header {
            background: linear-gradient(120deg, #292929, #454545);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 36px;
            margin: 0 0 15px;
        }

        .page-header p {
            color: #ddd;
            font-size: 15px;
            max-width: 650px;
            margin: auto;
            line-height: 1.7;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 22px;
        }

        .notices-area {
            padding: 45px 0 65px;
        }

        .filter-panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
        }

        .filter-panel h2 {
            margin: 0 0 18px;
            font-size: 19px;
            color: #292929;
        }

        .filter-controls {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .filter-controls input,
        .filter-controls select {
            flex: 1;
            min-width: 180px;
            padding: 13px;
            border: 1px solid #d0d0d0;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .filter-controls input:focus,
        .filter-controls select:focus {
            outline: none;
            border-color: #c5a46d;
        }

        .results-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .results-heading h2 {
            color: #292929;
            margin: 0;
            font-size: 23px;
        }

        .results-heading span {
            color: #777;
            font-size: 14px;
        }

        .notices-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .notice-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0,0,0,0.06);
            transition: transform 0.3s;
        }

        .notice-card:hover {
            transform: translateY(-5px);
        }

        .notice-banner {
            background: #292929;
            padding: 17px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .notice-category {
            color: #d6b77c;
            font-size: 13px;
            font-weight: bold;
        }

        .priority {
            font-size: 11px;
            font-weight: bold;
            padding: 6px 9px;
            border-radius: 20px;
            background: #eee8dc;
            color: #80663e;
        }

        .priority.urgent {
            background: #fce2df;
            color: #a13d34;
        }

        .priority.important {
            background: #fff0d5;
            color: #946b25;
        }

        .notice-body {
            padding: 22px;
        }

        .notice-date {
            color: #888;
            font-size: 12px;
        }

        .notice-body h3 {
            color: #292929;
            font-size: 18px;
            line-height: 1.4;
            margin: 14px 0;
        }

        .notice-body p {
            color: #666;
            font-size: 14px;
            line-height: 1.7;
            min-height: 95px;
        }

        .read-more {
            display: inline-block;
            margin-top: 10px;
            color: #967744;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        .no-results {
            display: none;
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 10px;
            color: #777;
        }

        .footer {
            background: #292929;
            color: #ccc;
            text-align: center;
            padding: 23px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .notices-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .nav-inner {
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .notices-grid {
                grid-template-columns: 1fr;
            }

            .results-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <header class="navbar">
        <div class="nav-inner">
            <a href="index.php" class="brand">CNBS</a>

            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="index.php#categories">Categories</a>
                <a href="notices.php">Notices</a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <!-- Page Heading -->
    <section class="page-header">
        <h1>Community Notices</h1>
        <p>
            Stay updated with the latest announcements, community events,
            maintenance schedules and important security alerts.
        </p>
    </section>

    <!-- Notices -->
    <main class="notices-area">
        <div class="container">

            <!-- Search and Filters -->
            <section class="filter-panel">
                <h2>Find a Notice</h2>

                <div class="filter-controls">

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search notices..."
                    >

                    <select id="categoryFilter">
                        <option value="">All Categories</option>
                        <option value="General" <?php echo $selectedCategory === 'General' ? 'selected' : ''; ?>>General</option>
                        <option value="Maintenance" <?php echo $selectedCategory === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="Community Event" <?php echo $selectedCategory === 'Community Event' ? 'selected' : ''; ?>>Community Event</option>
                        <option value="Security" <?php echo $selectedCategory === 'Security' ? 'selected' : ''; ?>>Security</option>
                        <option value="Lost &amp; Found" <?php echo $selectedCategory === 'Lost & Found' ? 'selected' : ''; ?>>Lost &amp; Found</option>
                    </select>

                    <select id="priorityFilter">
                        <option value="">All Priorities</option>
                        <option value="Urgent">Urgent</option>
                        <option value="Important">Important</option>
                        <option value="Normal">Normal</option>
                    </select>

                </div>
            </section>

            <div class="results-heading">
                <h2>All Announcements</h2>
                <span id="resultCount">
                    <?php echo count($notices); ?> notices available
                </span>
            </div>

            <!-- Notice Cards -->
            <div class="notices-grid" id="noticesGrid">

                <?php foreach ($notices as $notice): ?>

                    <article
                        class="notice-card"
                        data-category="<?php echo htmlspecialchars($notice['category']); ?>"
                        data-priority="<?php echo htmlspecialchars($notice['priority']); ?>"
                    >

                        <div class="notice-banner">

                            <span class="notice-category">
                                <?php echo htmlspecialchars($notice['category']); ?>
                            </span>

                            <span class="priority <?php echo strtolower($notice['priority']); ?>">
                                <?php echo htmlspecialchars($notice['priority']); ?>
                            </span>

                        </div>

                        <div class="notice-body">

                            <span class="notice-date">
                                <?php echo htmlspecialchars($notice['date']); ?>
                                • By
                                <?php echo htmlspecialchars($notice['author']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($notice['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($notice['summary']); ?>
                            </p>

                            <a
                                href="notice-details.php?id=<?php echo $notice['id']; ?>"
                                class="read-more"
                            >
                                Read Full Notice →
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <div class="no-results" id="noResults">
                <h3>No Notices Found</h3>
                <p>Try changing your search or filter selection.</p>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        &copy; <?php echo date('Y'); ?>
        Community Notice Board System (CNBS). All rights reserved.
    </footer>

    <!-- Search and Filter Functionality -->
    <script>
        const searchInput = document.getElementById("searchInput");
        const categoryFilter = document.getElementById("categoryFilter");
        const priorityFilter = document.getElementById("priorityFilter");

        const noticeCards = document.querySelectorAll(".notice-card");
        const resultCount = document.getElementById("resultCount");
        const noResults = document.getElementById("noResults");

        function filterNotices() {
            const searchText = searchInput.value.toLowerCase();
            const selectedCategory = categoryFilter.value;
            const selectedPriority = priorityFilter.value;

            let visibleCount = 0;

            noticeCards.forEach(card => {
                const cardText = card.textContent.toLowerCase();
                const cardCategory = card.dataset.category;
                const cardPriority = card.dataset.priority;

                const matchesSearch = cardText.includes(searchText);
                const matchesCategory =
                    selectedCategory === "" ||
                    cardCategory === selectedCategory;

                const matchesPriority =
                    selectedPriority === "" ||
                    cardPriority === selectedPriority;

                if (matchesSearch && matchesCategory && matchesPriority) {
                    card.style.display = "block";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            resultCount.textContent = visibleCount + " notices found";
            noResults.style.display =
                visibleCount === 0 ? "block" : "none";
        }

        searchInput.addEventListener("input", filterNotices);
        categoryFilter.addEventListener("change", filterNotices);
        priorityFilter.addEventListener("change", filterNotices);

        // Apply a category passed from the homepage as soon as the page loads.
        filterNotices();
    </script>

</body>
</html>
