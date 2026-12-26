
<?php
// Temporary sample data for frontend preview.
// Backend integration will replace this data later.

$user = [
    'name' => 'Alex Johnson',
    'email' => 'alex.johnson@email.com',
    'phone' => '+60 12-345 6789',
    'role' => 'Resident',
    'joined' => 'December 2026'
];

$myNotices = [
    [
        'title' => 'Community Garden Volunteer Drive',
        'category' => 'Community Event',
        'date' => '20 December 2026',
        'status' => 'Published'
    ],
    [
        'title' => 'Parking Area Maintenance Request',
        'category' => 'Maintenance',
        'date' => '18 December 2026',
        'status' => 'Pending'
    ]
];

$bookmarks = [
    [
        'title' => 'Water Supply Interruption Notice',
        'category' => 'Maintenance',
        'date' => '17 December 2026'
    ],
    [
        'title' => 'New Visitor QR Pass System',
        'category' => 'Security',
        'date' => '16 December 2026'
    ]
];

$notifications = [
    [
        'title' => 'Welcome to CNBS!',
        'message' => 'Your community account is ready.',
        'date' => 'Today'
    ],
    [
        'title' => 'New maintenance announcement',
        'message' => 'A new notice has been published.',
        'date' => 'Yesterday'
    ],
    [
        'title' => 'Community event reminder',
        'message' => 'Remember to check upcoming community events.',
        'date' => '2 days ago'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e5e6e8;
            color: #303030;
        }

        a {
            text-decoration: none;
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            background: #292929;
            color: white;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .brand {
            color: #d6b77c;
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 38px;
            display: block;
            padding-left: 12px;
        }

        .profile-mini {
            text-align: center;
            padding: 20px 10px;
            border-bottom: 1px solid #494949;
            margin-bottom: 25px;
        }

        .avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #d6b77c;
            color: #292929;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 27px;
            font-weight: bold;
            margin: 0 auto 12px;
        }

        .profile-mini h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .profile-mini p {
            color: #c5c5c5;
            font-size: 13px;
        }

        .sidebar-label {
            color: #999;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-nav a {
            color: #ddd;
            padding: 13px 14px;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: #d6b77c;
            color: #292929;
        }

        .sidebar-bottom {
            margin-top: 45px;
            border-top: 1px solid #494949;
            padding-top: 20px;
        }

        .sidebar-bottom a {
            color: #e0b0a8;
            display: block;
            padding: 12px;
            font-size: 14px;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #292929;
        }

        .topbar p {
            color: #777;
            font-size: 13px;
            margin-top: 6px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification-link {
            color: #80663e;
            font-size: 14px;
            font-weight: bold;
        }

        .top-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #d6b77c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #292929;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            background: linear-gradient(120deg, #292929, #454545);
            border-radius: 12px;
            padding: 32px;
            color: white;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .welcome-banner h2 {
            color: #d6b77c;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            color: #ddd;
            font-size: 14px;
            line-height: 1.7;
        }

        .gold-btn {
            display: inline-block;
            background: #d6b77c;
            color: #292929;
            padding: 13px 19px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.3s;
        }

        .gold-btn:hover {
            background: #e5c994;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .stat-card span {
            color: #777;
            font-size: 13px;
        }

        .stat-card h2 {
            font-size: 29px;
            color: #292929;
            margin-top: 12px;
        }

        .stat-card p {
            font-size: 12px;
            color: #967744;
            margin-top: 7px;
        }

        /* GENERAL SECTIONS */

        .dashboard-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 28px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            scroll-margin-top: 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-heading h2 {
            color: #292929;
            font-size: 19px;
        }

        .view-link {
            color: #967744;
            font-size: 13px;
            font-weight: bold;
        }

        /* NOTICE ROWS */

        .notice-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #eee;
        }

        .notice-row:last-child {
            border-bottom: none;
        }

        .notice-info h3 {
            color: #333;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .notice-info p {
            color: #888;
            font-size: 12px;
        }

        .status {
            font-size: 11px;
            padding: 7px 11px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .published {
            background: #e4f3e8;
            color: #367849;
        }

        .pending {
            background: #fff0d5;
            color: #946b25;
        }

        .category-tag {
            color: #967744;
            font-size: 12px;
            font-weight: bold;
        }

        /* NOTIFICATIONS */

        .notification-item {
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .notification-item p {
            color: #777;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .notification-item small {
            color: #999;
            font-size: 11px;
        }

        /* PROFILE */

        .profile-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .detail-item span {
            color: #888;
            font-size: 12px;
            display: block;
            margin-bottom: 7px;
        }

        .detail-item strong {
            color: #333;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            padding: 20px 0 5px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 950px) {
            .sidebar {
                width: 215px;
            }

            .main-content {
                padding: 25px 22px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .profile-mini {
                display: none;
            }

            .sidebar-label {
                display: none;
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-nav a {
                padding: 10px;
                font-size: 12px;
            }

            .sidebar-bottom {
                margin-top: 12px;
                padding-top: 8px;
            }

            .main-content {
                padding: 22px 15px;
            }

            .welcome-banner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .profile-details {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .notice-row {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <a href="index.php" class="brand">CNBS.</a>

        <div class="profile-mini">
            <div class="avatar">AJ</div>
            <h3><?php echo htmlspecialchars($user['name']); ?></h3>
            <p><?php echo htmlspecialchars($user['role']); ?></p>
        </div>

        <p class="sidebar-label">MAIN MENU</p>

        <nav class="sidebar-nav">
            <a href="#overview" class="active">Overview</a>
            <a href="#my-notices">My Notices</a>
            <a href="#bookmarks">Bookmarks</a>
            <a href="#notifications">Notifications</a>
        </nav>

        <p class="sidebar-label">ACCOUNT</p>

        <nav class="sidebar-nav">
            <a href="#profile">My Profile</a>
            <a href="#settings">Settings</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="login.php">Logout</a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOP BAR -->

        <header class="topbar" id="overview">

            <div>
                <h1>Dashboard Overview</h1>
                <p>Manage your community activities and announcements.</p>
            </div>

            <div class="topbar-right">
                <a href="#notifications" class="notification-link">
                    Notifications
                </a>

                <div class="top-avatar">AJ</div>
            </div>

        </header>


        <!-- WELCOME BANNER -->

        <section class="welcome-banner">

            <div>
                <h2>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>

                <p>
                    Stay connected with your neighborhood.
                    Keep track of your announcements and community updates
                    all in one place.
                </p>
            </div>

            <a href="notices.php" class="gold-btn">
                Explore Notices
            </a>

        </section>


        <!-- STATISTICS -->

        <section class="stats-grid">

            <div class="stat-card">
                <span>My Announcements</span>
                <h2><?php echo count($myNotices); ?></h2>
                <p>Your submitted notices</p>
            </div>

            <div class="stat-card">
                <span>Saved Notices</span>
                <h2><?php echo count($bookmarks); ?></h2>
                <p>Your bookmarked updates</p>
            </div>

            <div class="stat-card">
                <span>Notifications</span>
                <h2><?php echo count($notifications); ?></h2>
                <p>Community updates</p>
            </div>

        </section>


        <!-- MY NOTICES -->

        <section class="dashboard-section" id="my-notices">

            <div class="section-heading">
                <h2>My Announcements</h2>
                <a href="notices.php" class="view-link">Browse Notices →</a>
            </div>

            <?php foreach ($myNotices as $notice): ?>

                <div class="notice-row">

                    <div class="notice-info">
                        <h3><?php echo htmlspecialchars($notice['title']); ?></h3>

                        <p>
                            <?php echo htmlspecialchars($notice['category']); ?>
                            &nbsp; • &nbsp;
                            <?php echo htmlspecialchars($notice['date']); ?>
                        </p>
                    </div>

                    <span class="status <?php echo strtolower($notice['status']); ?>">
                        <?php echo htmlspecialchars($notice['status']); ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- BOOKMARKS -->

        <section class="dashboard-section" id="bookmarks">

            <div class="section-heading">
                <h2>Saved Notices</h2>
                <a href="notices.php" class="view-link">Find More →</a>
            </div>

            <?php foreach ($bookmarks as $bookmark): ?>

                <div class="notice-row">

                    <div class="notice-info">
                        <h3><?php echo htmlspecialchars($bookmark['title']); ?></h3>

                        <p>
                            <?php echo htmlspecialchars($bookmark['category']); ?>
                            &nbsp; • &nbsp;
                            <?php echo htmlspecialchars($bookmark['date']); ?>
                        </p>
                    </div>

                    <span class="category-tag">Bookmarked</span>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- NOTIFICATIONS -->

        <section class="dashboard-section" id="notifications">

            <div class="section-heading">
                <h2>Recent Notifications</h2>
                <span class="category-tag">Latest Updates</span>
            </div>

            <?php foreach ($notifications as $notification): ?>

                <div class="notification-item">

                    <h3><?php echo htmlspecialchars($notification['title']); ?></h3>

                    <p><?php echo htmlspecialchars($notification['message']); ?></p>

                    <small><?php echo htmlspecialchars($notification['date']); ?></small>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- PROFILE -->

        <section class="dashboard-section" id="profile">

            <div class="section-heading">
                <h2>My Profile</h2>
                <span class="category-tag">Account Information</span>
            </div>

            <div class="profile-details">

                <div class="detail-item">
                    <span>Full Name</span>
                    <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Email Address</span>
                    <strong><?php echo htmlspecialchars($user['email']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Phone Number</span>
                    <strong><?php echo htmlspecialchars($user['phone']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Account Role</span>
                    <strong><?php echo htmlspecialchars($user['role']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Member Since</span>
                    <strong><?php echo htmlspecialchars($user['joined']); ?></strong>
                </div>

            </div>

        </section>


        <!-- SETTINGS PLACEHOLDER -->

        <section class="dashboard-section" id="settings">

            <div class="section-heading">
                <h2>Account Settings</h2>
            </div>

            <p style="color:#777; font-size:14px; line-height:1.7;">
                Account settings and profile editing will be available
                after backend integration.
            </p>

        </section>


        <footer class="footer">
            &copy; <?php echo date('Y'); ?>
            Community Notice Board System (CNBS).
            All rights reserved.
        </footer>

    </main>

</div>

</body>
</html>
