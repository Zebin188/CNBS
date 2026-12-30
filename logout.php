
<?php

/**
 * CNBS - Secure Logout
 * Compatible with root-level auth.php
 */

require_once __DIR__ . '/auth.php';

start_secure_session();

// Only process logout through POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? null;

    // Verify CSRF token.
    if (!is_string($token) || !verify_csrf_token($token)) {
        http_response_code(403);
        exit('Invalid security token. Please return and try again.');
    }

    // Destroy the current user's session.
    logout_user();

    // Redirect to login page.
    cnbs_redirect('login.php');
    exit;
}

// Display confirmation page for GET requests.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logout | CNBS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #e8e7e4;
            color: #292929;
        }

        .logout-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            text-align: center;
            background: #fff;
            border: 1px solid #dedbd5;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.09);
        }

        .logout-card h1 {
            margin: 0 0 12px;
            font-size: 25px;
        }

        .logout-card p {
            color: #77736c;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .logout-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            background: #292929;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #a17b3f;
        }

        .cancel-link {
            display: inline-block;
            margin-top: 18px;
            color: #a17b3f;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .cancel-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <main class="logout-card">

        <h1>Logout</h1>

        <p>
            Are you sure you want to log out of your
            Community Notice Board System account?
        </p>

        <form method="POST" action="logout.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="logout-button">
                Yes, Log Me Out
            </button>

        </form>

        <a href="javascript:history.back()" class="cancel-link">
            Cancel and Return
        </a>

    </main>

</body>
</html>
