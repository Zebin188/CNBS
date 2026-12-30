
<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/includes/database.php';

start_secure_session();

$error = '';
$email = '';

// If the user is already logged in, send them to the correct dashboard.
if (is_logged_in()) {
    $user = current_user();
    $role = $user['role'] ?? 'user';

    if ($role === 'admin') {
        cnbs_redirect('admin-dashboard.php');
    } else {
        cnbs_redirect('user-dashboard.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? '';

    // Validate CSRF token.
    if (!verify_csrf_token($submittedToken)) {
        $error = 'Your session has expired. Please refresh the page and try again.';
    } elseif ($email === '' || $password === '') {
        $error = 'Please enter your email address and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {

        try {
            $stmt = $conn->prepare(
                "SELECT user_id, username, email, password, role, status
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->bind_param('s', $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            if (
                !$user ||
                !password_verify($password, $user['password'])
            ) {
                $error = 'Invalid email address or password.';
            } elseif (($user['status'] ?? '') !== 'active') {
                $error = 'Your account is inactive. Please contact the administrator.';
            } else {

                // Create a secure authenticated session.
                establish_user_session($user);

                // Record successful login.
                if (function_exists('log_audit')) {
                    log_audit(
                        $conn,
                        (int) $user['user_id'],
                        'LOGIN',
                        'User logged in successfully.'
                    );
                }

                // Redirect according to account role.
                if ($user['role'] === 'admin') {
                    cnbs_redirect('admin-dashboard.php');
                } else {
                    cnbs_redirect('user-dashboard.php');
                }
            }

        } catch (Throwable $e) {
            error_log('CNBS login error: ' . $e->getMessage());
            $error = 'Unable to process your login right now. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CNBS</title>
    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #38322c 0%, #1c1a18 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 42px;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .brand {
            display: block;
            text-align: center;
            margin-bottom: 30px;
            color: #292929;
        }

        .brand-logo {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 65px;
            height: 65px;
            background: #292929;
            color: #d6b77c;
            border-radius: 12px;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .brand h1 {
            margin: 0;
            color: #292929;
            font-size: 25px;
            line-height: 1.25;
        }

        .brand p {
            color: #777;
            font-size: 13px;
            margin-top: 8px;
        }

        .login-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-heading h2 {
            color: #292929;
            margin-bottom: 8px;
        }

        .login-heading p {
            color: #777;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d0d0d0;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #c5a46d;
            box-shadow: 0 0 0 2px rgba(197, 164, 109, 0.15);
        }

        .login-error {
            background: #fff0f0;
            color: #a12626;
            border: 1px solid #e7baba;
            border-radius: 7px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-options {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            font-size: 13px;
            margin-bottom: 23px;
        }

        .form-options a,
        .register-link a {
            color: #967744;
            text-decoration: none;
            font-weight: bold;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #292929;
            color: #d6b77c;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #c5a46d;
            color: #292929;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        .back-home:hover {
            color: #967744;
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .login-wrapper {
                padding: 28px 20px;
                border-radius: 12px;
            }

            .brand-logo {
                width: 56px;
                height: 56px;
                font-size: 20px;
            }

            .brand h1 {
                font-size: 21px;
            }

            .login-heading h2 {
                font-size: 20px;
            }

            .form-group input {
                padding: 12px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
<main class="login-wrapper">

    <div class="brand">
        <div class="brand-logo">CNBS</div>
        <h1>Community Notice Board</h1>
        <p>Stay Connected. Stay Informed.</p>
    </div>

    <div class="login-heading">
        <h2>Welcome Back</h2>
        <p>Sign in to access your community account.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="login-error" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-options">
            <a href="#" title="Password recovery is not connected yet">
                Forgot Password?
            </a>
        </div>

        <button type="submit" class="login-btn">
            Login to Account
        </button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Create an Account</a>
    </div>

    <a href="index.php" class="back-home">
        &larr; Back to Homepage
    </a>

</main>
</body>
</html>
