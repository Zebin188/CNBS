
<?php
declare(strict_types=1);

/**
 * CNBS - Admin Dashboard
 * Uses root-level auth.php and includes/database.php.
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/includes/database.php';

if (file_exists(__DIR__ . '/includes/functions.php')) {
    require_once __DIR__ . '/includes/functions.php';
}

start_secure_session();
require_role('admin');

$admin = current_user();

if (!$admin) {
    cnbs_redirect('login.php');
    exit;
}

/* -------------------------------------------------
   HELPER FUNCTIONS
------------------------------------------------- */

function admin_escape($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function admin_table_exists(mysqli $conn, string $table): bool
{
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM information_schema.tables
         WHERE table_schema = DATABASE()
         AND table_name = ?"
    );

    $stmt->bind_param('s', $table);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)($result['total'] ?? 0) > 0;
}

function admin_column_exists(
    mysqli $conn,
    string $table,
    string $column
): bool {
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM information_schema.columns
         WHERE table_schema = DATABASE()
         AND table_name = ?
         AND column_name = ?"
    );

    $stmt->bind_param('ss', $table, $column);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)($result['total'] ?? 0) > 0;
}

function admin_count(mysqli $conn, string $table): int
{
    if (!admin_table_exists($conn, $table)) {
        return 0;
    }

    // Table names are restricted to internal constants.
    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");

    return (int)($result->fetch_assoc()['total'] ?? 0);
}

function admin_flash(string $message, string $type = 'success'): void
{
    $_SESSION['admin_flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/* -------------------------------------------------
   CSRF AND POST ACTIONS
------------------------------------------------- */

$csrf = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;

    if (!is_string($token) || !verify_csrf_token($token)) {
        http_response_code(403);
        exit('Invalid security token. Please refresh the page and try again.');
    }

    $action = $_POST['action'] ?? '';

    try {
        switch ($action) {

            /* APPROVE / REJECT NOTICE */

            case 'approve_notice':
            case 'reject_notice':

                $noticeId = filter_input(
                    INPUT_POST,
                    'notice_id',
                    FILTER_VALIDATE_INT
                );

                if (!$noticeId || !admin_table_exists($conn, 'notices')) {
                    throw new RuntimeException('Invalid notice.');
                }

                if (!admin_column_exists($conn, 'notices', 'status')) {
                    throw new RuntimeException(
                        'Your notices table does not have a status column. Update the database schema before enabling notice moderation.'
                    );
                }

                $newStatus = $action === 'approve_notice'
                    ? 'published'
                    : 'rejected';

                $stmt = $conn->prepare(
                    "UPDATE notices SET status = ? WHERE notice_id = ?"
                );

                $stmt->bind_param('si', $newStatus, $noticeId);
                $stmt->execute();
                $stmt->close();

                if (function_exists('log_audit')) {
                    log_audit(
                        $conn,
                        (int)$admin['user_id'],
                        strtoupper($action),
                        "Notice ID: $noticeId"
                    );
                }

                admin_flash('Notice status updated successfully.');
                break;

            /* ACTIVATE / DEACTIVATE USER */

            case 'toggle_user':

                $userId = filter_input(
                    INPUT_POST,
                    'user_id',
                    FILTER_VALIDATE_INT
                );

                if (!$userId || !admin_table_exists($conn, 'users')) {
                    throw new RuntimeException('Invalid user.');
                }

                if ((int)$userId === (int)$admin['user_id']) {
                    throw new RuntimeException(
                        'You cannot deactivate your own account.'
                    );
                }

                $stmt = $conn->prepare(
                    "SELECT status, role FROM users WHERE user_id = ?"
                );

                $stmt->bind_param('i', $userId);
                $stmt->execute();

                $targetUser = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if (!$targetUser) {
                    throw new RuntimeException('User not found.');
                }

                if ($targetUser['role'] === 'admin') {
                    throw new RuntimeException(
                        'Administrator accounts cannot be changed here.'
                    );
                }

                $newStatus = strtolower($targetUser['status']) === 'active'
                    ? 'inactive'
                    : 'active';

                $stmt = $conn->prepare(
                    "UPDATE users SET status = ? WHERE user_id = ?"
                );

                $stmt->bind_param('si', $newStatus, $userId);
                $stmt->execute();
                $stmt->close();

                if (function_exists('log_audit')) {
                    log_audit(
                        $conn,
                        (int)$admin['user_id'],
                        'CHANGE_USER_STATUS',
                        "User ID: $userId, status: $newStatus"
                    );
                }

                admin_flash('User status updated successfully.');
                break;

            /* ADD CATEGORY */

            case 'add_category':

                if (!admin_table_exists($conn, 'categories')) {
                    throw new RuntimeException(
                        'Categories table was not found.'
                    );
                }

                $categoryName = trim($_POST['category_name'] ?? '');
                $description = trim($_POST['description'] ?? '');

                if ($categoryName === '' || strlen($categoryName) > 100) {
                    throw new RuntimeException(
                        'Enter a valid category name.'
                    );
                }

                $hasDescription = admin_column_exists(
                    $conn,
                    'categories',
                    'description'
                );

                $nameColumn = admin_column_exists(
                    $conn,
                    'categories',
                    'category_name'
                ) ? 'category_name' : 'name';

                if (!admin_column_exists($conn, 'categories', $nameColumn)) {
                    throw new RuntimeException(
                        'The category name column was not found.'
                    );
                }

                if ($hasDescription) {
                    $stmt = $conn->prepare(
                        "INSERT INTO categories (`$nameColumn`, description)
                         VALUES (?, ?)"
                    );

                    $stmt->bind_param(
                        'ss',
                        $categoryName,
                        $description
                    );
                } else {
                    $stmt = $conn->prepare(
                        "INSERT INTO categories (`$nameColumn`) VALUES (?)"
                    );

                    $stmt->bind_param('s', $categoryName);
                }

                $stmt->execute();
                $stmt->close();

                admin_flash('Category added successfully.');
                break;

            default:
                throw new RuntimeException('Unknown action.');
        }

    } catch (Throwable $e) {
        error_log('CNBS admin dashboard: ' . $e->getMessage());
        admin_flash($e->getMessage(), 'error');
    }

    cnbs_redirect('admin-dashboard.php');
    exit;
}

/* -------------------------------------------------
   DASHBOARD DATA
------------------------------------------------- */

$totalNotices = admin_count($conn, 'notices');
$totalUsers = admin_count($conn, 'users');
$totalCategories = admin_count($conn, 'categories');
$totalComments = admin_count($conn, 'comments');

$pendingNotices = 0;
$publishedNotices = 0;
$notices = [];

if (admin_table_exists($conn, 'notices')) {

    if (admin_column_exists($conn, 'notices', 'status')) {

        $result = $conn->query(
            "SELECT
                SUM(LOWER(status) = 'pending') AS pending,
                SUM(LOWER(status) IN ('published', 'approved')) AS published
             FROM notices"
        );

        $stats = $result->fetch_assoc();

        $pendingNotices = (int)($stats['pending'] ?? 0);
        $publishedNotices = (int)($stats['published'] ?? 0);
    }

    $hasCategory = admin_table_exists($conn, 'categories')
        && admin_column_exists($conn, 'notices', 'category_id');

    if ($hasCategory) {
        $result = $conn->query(
            "SELECT n.notice_id, n.title, n.status,
                    c.category_name AS category
             FROM notices n
             LEFT JOIN categories c ON n.category_id = c.category_id
             ORDER BY n.created_at DESC
             LIMIT 100"
        );
    } else {
        $result = $conn->query(
            "SELECT notice_id, title, status,
                    '' AS category
             FROM notices
             ORDER BY created_at DESC
             LIMIT 100"
        );
    }

    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
}

$users = [];

if (admin_table_exists($conn, 'users')) {
    $result = $conn->query(
        "SELECT user_id, username, email, role, status
         FROM users
         ORDER BY user_id DESC
         LIMIT 100"
    );

    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

$categories = [];

if (admin_table_exists($conn, 'categories')) {

    $nameColumn = admin_column_exists(
        $conn,
        'categories',
        'category_name'
    ) ? 'category_name' : 'name';

    if (admin_column_exists($conn, 'categories', $nameColumn)) {
        $result = $conn->query(
            "SELECT category_id, `$nameColumn` AS category_name
             FROM categories
             ORDER BY category_id DESC"
        );

        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}

$comments = [];

if (
    admin_table_exists($conn, 'comments')
    && admin_column_exists($conn, 'comments', 'comment_id')
    && admin_column_exists($conn, 'comments', 'content')
) {
    $result = $conn->query(
        "SELECT comment_id, content, status
         FROM comments
         ORDER BY comment_id DESC
         LIMIT 50"
    );

    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
}

$logs = [];

if (admin_table_exists($conn, 'audit_logs')) {
    $result = $conn->query(
        "SELECT log_id, user_id, action, details
         FROM audit_logs
         ORDER BY log_id DESC
         LIMIT 30"
    );

    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf7f2;
            color: #292929;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: #292929;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            color: #d6b77c;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .sidebar p {
            color: #ccc;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #d6b77c;
            color: #292929;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .welcome {
            background: #292929;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #d6b77c;
            margin-bottom: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card,
        .section {
            background: white;
            border: 1px solid #e6ddd0;
            border-radius: 10px;
        }

        .stat-card {
            padding: 25px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
            color: #b67c3b;
        }

        .section {
            padding: 25px;
            margin-bottom: 25px;
        }

        .section h2 {
            margin-bottom: 20px;
        }

        .section > p {
            margin-bottom: 15px;
            color: #5c5349;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #e6ddd0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #d6b77c;
            color: #292929;
        }

        tr:nth-child(even) {
            background: #faf7f2;
        }

        .action-btn {
            display: inline-block;
            background: #b67c3b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin: 3px;
            font-size: 13px;
        }

        .action-btn:hover {
            background: #967744;
        }

        .danger-btn {
            background: #b84242;
        }

        .danger-btn:hover {
            background: #923333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: inherit;
        }

        .flash {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .flash.success {
            background: #e6f4e9;
            color: #205b30;
        }

        .flash.error {
            background: #fbe8e8;
            color: #922d2d;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .footer-text {
            text-align: center;
            color: #777;
            font-size: 12px;
            padding: 20px;
        }

        .logout-form {
            margin: 8px 0;
        }

        .logout-form button {
            width: 100%;
            background: transparent;
            color: white;
            border: none;
            text-align: left;
            padding: 12px;
            cursor: pointer;
            font-size: 15px;
            border-radius: 6px;
        }

        .logout-form button:hover {
            background: #b84242;
        }

        @media (max-width: 800px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 15px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>CNBS.</h2>
        <p>System Administrator</p>

        <nav>
            <a href="#overview">Dashboard Overview</a>
            <a href="#notices">Manage Notices</a>
            <a href="#users">Manage Users</a>
            <a href="#categories">Manage Categories</a>
            <a href="#comments">Moderate Comments</a>
            <a href="#logs">Audit Logs</a>
        </nav>

        <hr>

        <a href="index.php">Back to Homepage</a>
        <a href="notices.php">Public Notices</a>

        <form class="logout-form" method="POST" action="logout.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= admin_escape(csrf_token()) ?>"
            >
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main-content">

        <div class="welcome">
            <h1>
                Welcome Back,
                <?= admin_escape($admin['full_name'] ?? $admin['username'] ?? 'Admin') ?>!
            </h1>

            <p>
                Manage community notices, users, categories and system activities.
            </p>
        </div>

        <?php if ($flash): ?>
            <div class="flash <?= admin_escape($flash['type']) ?>">
                <?= admin_escape($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- OVERVIEW -->

        <section class="section" id="overview">
            <h2>Dashboard Overview</h2>

            <div class="stats">

                <div class="stat-card">
                    <h3>Total Notices</h3>
                    <p><?= $totalNotices ?></p>
                </div>

                <div class="stat-card">
                    <h3>Pending Notices</h3>
                    <p><?= $pendingNotices ?></p>
                </div>

                <div class="stat-card">
                    <h3>Published Notices</h3>
                    <p><?= $publishedNotices ?></p>
                </div>

                <div class="stat-card">
                    <h3>Registered Users</h3>
                    <p><?= $totalUsers ?></p>
                </div>

                <div class="stat-card">
                    <h3>Categories</h3>
                    <p><?= $totalCategories ?></p>
                </div>

                <div class="stat-card">
                    <h3>Comments</h3>
                    <p><?= $totalComments ?></p>
                </div>

            </div>
        </section>

        <!-- NOTICES -->

        <section class="section" id="notices">
            <h2>Manage Notices</h2>
            <p>Review community announcements.</p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Notice Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($notices)): ?>
                        <tr>
                            <td colspan="5">No notices found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($notices as $notice): ?>
                            <tr>
                                <td><?= (int)$notice['notice_id'] ?></td>
                                <td><?= admin_escape($notice['title']) ?></td>
                                <td><?= admin_escape($notice['category']) ?></td>
                                <td class="status">
                                    <?= admin_escape($notice['status']) ?>
                                </td>
                                <td>
                                    <?php if (strtolower($notice['status']) === 'pending'): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="csrf_token" value="<?= admin_escape($csrf) ?>">
                                            <input type="hidden" name="action" value="approve_notice">
                                            <input type="hidden" name="notice_id" value="<?= (int)$notice['notice_id'] ?>">
                                            <button class="action-btn" type="submit">Approve</button>
                                        </form>

                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="csrf_token" value="<?= admin_escape($csrf) ?>">
                                            <input type="hidden" name="action" value="reject_notice">
                                            <input type="hidden" name="notice_id" value="<?= (int)$notice['notice_id'] ?>">
                                            <button class="action-btn danger-btn" type="submit">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        Reviewed
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- USERS -->

        <section class="section" id="users">
            <h2>Manage Users</h2>
            <p>View and manage registered users.</p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= (int)$user['user_id'] ?></td>
                                <td><?= admin_escape($user['username']) ?></td>
                                <td><?= admin_escape($user['email']) ?></td>
                                <td><?= admin_escape($user['role']) ?></td>
                                <td><?= admin_escape($user['status']) ?></td>
                                <td>
                                    <?php if (
                                        strtolower($user['role']) !== 'admin'
                                        && (int)$user['user_id'] !== (int)$admin['user_id']
                                    ): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= admin_escape($csrf) ?>">
                                            <input type="hidden" name="action" value="toggle_user">
                                            <input type="hidden" name="user_id" value="<?= (int)$user['user_id'] ?>">

                                            <button
                                                class="action-btn <?= strtolower($user['status']) === 'active' ? 'danger-btn' : '' ?>"
                                                type="submit"
                                            >
                                                <?= strtolower($user['status']) === 'active' ? 'Deactivate' : 'Activate' ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        Protected
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- CATEGORIES -->

        <section class="section" id="categories">
            <h2>Manage Categories</h2>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= admin_escape($csrf) ?>">
                <input type="hidden" name="action" value="add_category">

                <div class="form-group">
                    <label for="categoryName">Category Name</label>
                    <input
                        type="text"
                        id="categoryName"
                        name="category_name"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="categoryDescription">Description</label>
                    <textarea
                        id="categoryDescription"
                        name="description"
                        rows="3"
                    ></textarea>
                </div>

                <button type="submit" class="action-btn">
                    Add Category
                </button>
            </form>

            <br>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="2">No categories found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= (int)$category['category_id'] ?></td>
                                <td><?= admin_escape($category['category_name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- COMMENTS -->

        <section class="section" id="comments">
            <h2>Moderate Comments</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Comment</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($comments)): ?>
                        <tr>
                            <td colspan="3">
                                No comments found, or the comment schema needs integration.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                            <tr>
                                <td><?= (int)$comment['comment_id'] ?></td>
                                <td><?= admin_escape($comment['content']) ?></td>
                                <td><?= admin_escape($comment['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- AUDIT LOGS -->

        <section class="section" id="logs">
            <h2>Audit Logs</h2>
            <p>Recent system activities.</p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Log ID</th>
                            <th>User ID</th>
                            <th>Action</th>
                            <th>Details</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="4">No audit logs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= (int)$log['log_id'] ?></td>
                                <td><?= (int)$log['user_id'] ?></td>
                                <td><?= admin_escape($log['action']) ?></td>
                                <td><?= admin_escape($log['details']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="footer-text">
            &copy; <?= date('Y') ?> Community Notice Board System. All rights reserved.
        </footer>

    </main>
</div>

</body>
</html>
