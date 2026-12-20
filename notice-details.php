
<?php
// Sample notice for frontend preview.
// The backend will later retrieve the notice from MySQL.
$notice = [
    'category' => 'Maintenance',
    'priority' => 'Urgent',
    'date' => '17 December 2026',
    'author' => 'Facility Management',
    'title' => 'Water Supply Interruption Notice',
    'summary' => 'Scheduled tank cleaning for Block A and Block B.',
    'content' => 'Please be informed that scheduled water tank cleaning will be carried out for Block A and Block B this Saturday. During this maintenance period, the water supply may be temporarily interrupted. Residents are advised to store sufficient water in advance for their daily needs.',
    'location' => 'Block A and Block B',
    'time' => '9:00 AM – 2:00 PM'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notice Details | CNBS</title>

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
            max-width: 1150px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            color: #d6b77c;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 22px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #d6b77c;
        }

        .page-container {
            max-width: 950px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            margin-bottom: 22px;
            font-size: 14px;
            color: #777;
        }

        .breadcrumb a {
            color: #967744;
            text-decoration: none;
        }

        .notice-card {
            background: #fff;
            border-radius: 13px;
            padding: 38px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .notice-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .category {
            background: #eee8dc;
            color: #80663e;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .priority {
            background: #fce9e7;
            color: #a13d34;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .notice-title {
            color: #292929;
            font-size: 31px;
            line-height: 1.3;
            margin: 0 0 18px;
        }

        .notice-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            color: #777;
            font-size: 13px;
            border-bottom: 1px solid #e2e2e2;
            padding-bottom: 22px;
            margin-bottom: 25px;
        }

        .notice-content {
            font-size: 15px;
            line-height: 1.9;
            color: #555;
        }

        .notice-content h3 {
            color: #292929;
            margin-top: 28px;
        }

        .notice-info {
            background: #f4f4f2;
            border-left: 4px solid #c5a46d;
            padding: 20px;
            margin-top: 25px;
            border-radius: 5px;
        }

        .notice-info p {
            margin: 8px 0;
            font-size: 14px;
        }

        .notice-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #292929;
            color: #d6b77c;
        }

        .btn-primary:hover {
            background: #c5a46d;
            color: #292929;
        }

        .btn-secondary {
            background: #e5e6e8;
            color: #333;
        }

        .comments-section {
            margin-top: 30px;
            background: #fff;
            padding: 30px;
            border-radius: 13px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .comments-section h2 {
            color: #292929;
            margin-top: 0;
        }

        .comment-box {
            width: 100%;
            padding: 14px;
            border: 1px solid #d0d0d0;
            border-radius: 7px;
            resize: vertical;
            font-family: Arial, sans-serif;
            margin: 12px 0;
        }

        .comment-box:focus {
            outline: none;
            border-color: #c5a46d;
        }

        .login-message {
            color: #777;
            font-size: 14px;
        }

        .login-message a {
            color: #967744;
            font-weight: bold;
            text-decoration: none;
        }

        .footer {
            background: #292929;
            color: #ccc;
            text-align: center;
            padding: 22px;
            margin-top: 55px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .nav-inner {
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .notice-card {
                padding: 24px 20px;
            }

            .notice-title {
                font-size: 25px;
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
                <a href="index.php#notices">Notices</a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <main class="page-container">

        <div class="breadcrumb">
            <a href="index.php">Home</a> /
            <a href="index.php#notices">Notices</a> /
            Notice Details
        </div>

        <!-- Notice Details -->
        <article class="notice-card">

            <div class="notice-top">
                <span class="category">
                    <?php echo htmlspecialchars($notice['category']); ?>
                </span>

                <span class="priority">
                    <?php echo htmlspecialchars($notice['priority']); ?>
                </span>
            </div>

            <h1 class="notice-title">
                <?php echo htmlspecialchars($notice['title']); ?>
            </h1>

            <div class="notice-meta">
                <span>📅 <?php echo htmlspecialchars($notice['date']); ?></span>
                <span>👤 <?php echo htmlspecialchars($notice['author']); ?></span>
            </div>

            <div class="notice-content">

                <p>
                    <strong>
                        <?php echo htmlspecialchars($notice['summary']); ?>
                    </strong>
                </p>

                <h3>Notice Description</h3>

                <p>
                    <?php echo htmlspecialchars($notice['content']); ?>
                </p>

                <div class="notice-info">
                    <h3>Maintenance Information</h3>

                    <p>
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($notice['location']); ?>
                    </p>

                    <p>
                        <strong>Time:</strong>
                        <?php echo htmlspecialchars($notice['time']); ?>
                    </p>

                    <p>
                        <strong>Issued By:</strong>
                        <?php echo htmlspecialchars($notice['author']); ?>
                    </p>
                </div>

            </div>

            <div class="notice-actions">
                <button type="button" class="btn btn-primary"
                    onclick="alert('Bookmark functionality will be connected by the backend team.')">
                    ☆ Bookmark Notice
                </button>

                <a href="index.php#notices" class="btn btn-secondary">
                    ← Back to Notices
                </a>
            </div>

        </article>

        <!-- Comments -->
        <section class="comments-section">

            <h2>Community Discussion</h2>

            <p class="login-message">
                Login to share your comments about this announcement.
                <a href="login.php">Login here</a>
            </p>

            <form action="#" method="POST">
                <textarea
                    class="comment-box"
                    name="comment"
                    rows="4"
                    placeholder="Write your comment here..."
                    disabled
                ></textarea>

                <button type="button" class="btn btn-primary"
                    onclick="alert('Please login before commenting.')">
                    Post Comment
                </button>
            </form>

        </section>

    </main>

    <footer class="footer">
        &copy; <?php echo date('Y'); ?>
        Community Notice Board System (CNBS). All rights reserved.
    </footer>

</body>
</html>
