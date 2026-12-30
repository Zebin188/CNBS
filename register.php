
<?php
declare(strict_types=1);

/**
 * CNBS - User Registration
 * Compatible with:
 * - auth.php
 * - includes/database.php
 * - cnbs.users table
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/includes/database.php';

start_secure_session();
redirect_if_logged_in();

$errors = [];
$success = false;

$firstName = '';
$lastName  = '';
$email     = '';
$phone     = '';

/**
 * Safely display user-provided values.
 */
function register_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token.
    $token = $_POST['csrf_token'] ?? null;

    if (!is_string($token) || !verify_csrf_token($token)) {
        $errors[] = 'Your session has expired. Please refresh the page and try again.';
    }

    // Collect and clean form values.
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $lastName  = trim((string) ($_POST['last_name'] ?? ''));
    $email     = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone     = trim((string) ($_POST['phone'] ?? ''));

    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    $termsAccepted = isset($_POST['terms']);

    // Validate first name.
    if ($firstName === '') {
        $errors[] = 'First name is required.';
    } elseif (mb_strlen($firstName) > 100) {
        $errors[] = 'First name cannot exceed 100 characters.';
    }

    // Validate last name.
    if ($lastName === '') {
        $errors[] = 'Last name is required.';
    } elseif (mb_strlen($lastName) > 100) {
        $errors[] = 'Last name cannot exceed 100 characters.';
    }

    // Validate email.
    if ($email === '') {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email address cannot exceed 100 characters.';
    }

    // Validate phone number.
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (strlen($phone) > 20) {
        $errors[] = 'Phone number must not exceed 20 characters.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = 'Please enter a valid phone number.';
    }

    // Validate password.
    if ($password === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password cannot exceed 72 bytes.';
    }

    // Confirm password.
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    // Terms and conditions.
    if (!$termsAccepted) {
        $errors[] = 'You must accept the Terms and Conditions.';
    }

    // Continue only if validation passes.
    if (empty($errors)) {

        try {
            // Check whether the email already exists.
            $emailCheck = $conn->prepare(
                'SELECT user_id FROM users WHERE email = ? LIMIT 1'
            );

            $emailCheck->bind_param('s', $email);
            $emailCheck->execute();
            $emailCheck->store_result();

            if ($emailCheck->num_rows > 0) {
                $errors[] = 'An account with this email address already exists.';
            }

            $emailCheck->close();

            if (empty($errors)) {

                // Generate a username from the user's name.
                $nameForUsername = strtolower($firstName . '_' . $lastName);

                $baseUsername = preg_replace(
                    '/[^a-z0-9_]+/',
                    '_',
                    $nameForUsername
                );

                $baseUsername = trim((string) $baseUsername, '_');

                if ($baseUsername === '') {
                    $baseUsername = 'resident';
                }

                // Leave room for the random suffix.
                $baseUsername = substr($baseUsername, 0, 38);

                $username = $baseUsername . '_' . bin2hex(random_bytes(4));

                // Check username uniqueness.
                $usernameCheck = $conn->prepare(
                    'SELECT user_id FROM users WHERE username = ? LIMIT 1'
                );

                $usernameCheck->bind_param('s', $username);
                $usernameCheck->execute();
                $usernameCheck->store_result();

                if ($usernameCheck->num_rows > 0) {
                    $errors[] = 'Unable to generate a username. Please try again.';
                }

                $usernameCheck->close();

                if (empty($errors)) {

                    // Hash password securely.
                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    if ($hashedPassword === false) {
                        throw new RuntimeException('Password hashing failed.');
                    }

                    // Public registrations always receive the user role.
                    $role = 'user';
                    $status = 'active';

                    // Insert the new user.
                    $insert = $conn->prepare(
                        'INSERT INTO users
                        (
                            username,
                            first_name,
                            last_name,
                            email,
                            phone,
                            password,
                            role,
                            status
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                    );

                    $insert->bind_param(
                        'ssssssss',
                        $username,
                        $firstName,
                        $lastName,
                        $email,
                        $phone,
                        $hashedPassword,
                        $role,
                        $status
                    );

                    $insert->execute();

                    $newUserId = (int) $conn->insert_id;

                    $insert->close();

                    // Record the registration in the audit log.
                    log_audit(
                        $conn,
                        $newUserId,
                        'REGISTER',
                        'New resident account registered.'
                    );

                    $success = true;

                    // Clear submitted values after successful registration.
                    $firstName = '';
                    $lastName = '';
                    $email = '';
                    $phone = '';
                }
            }

        } catch (mysqli_sql_exception $e) {

            error_log('CNBS registration database error: ' . $e->getMessage());

            if ((int) $e->getCode() === 1062) {
                $errors[] = 'This email address or username is already registered.';
            } else {
                $errors[] = 'Registration could not be completed. Please try again.';
            }

        } catch (Throwable $e) {

            error_log('CNBS registration error: ' . $e->getMessage());

            $errors[] = 'An unexpected error occurred. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #e8e7e4;
            color: #292929;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 18px;
        }

        .register-card {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            padding: 38px;
            border-radius: 12px;
            border: 1px solid #dedbd5;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.09);
        }

        .register-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .register-heading h1 {
            margin: 0 0 9px;
            font-size: 28px;
            color: #292929;
        }

        .register-heading p {
            margin: 0;
            color: #77736c;
            font-size: 14px;
            line-height: 1.5;
        }

        .brand-name {
            color: #b38d4d;
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #3a3834;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            border: 1px solid #d8d5cf;
            border-radius: 6px;
            background: #fafafa;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: #b38d4d;
            box-shadow: 0 0 0 3px rgba(179, 141, 77, 0.12);
        }

        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 8px 0 22px;
            font-size: 13px;
            line-height: 1.5;
            color: #68645d;
        }

        .terms-row input {
            margin-top: 3px;
            accent-color: #b38d4d;
        }

        .terms-row a,
        .login-link a {
            color: #a17b3f;
            font-weight: 600;
            text-decoration: none;
        }

        .terms-row a:hover,
        .login-link a:hover {
            text-decoration: underline;
        }

        .register-button {
            width: 100%;
            height: 47px;
            border: none;
            border-radius: 6px;
            background: #292929;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .register-button:hover {
            background: #a17b3f;
        }

        .login-link {
            margin-top: 23px;
            text-align: center;
            color: #77736c;
            font-size: 13px;
        }

        .message {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.5;
        }

        .error-message {
            background: #fff0ef;
            border: 1px solid #e8b9b5;
            color: #9c3028;
        }

        .success-message {
            background: #edf8f0;
            border: 1px solid #b9dfc2;
            color: #246b3a;
        }

        .message ul {
            margin: 0;
            padding-left: 20px;
        }

        @media (max-width: 520px) {
            .register-card {
                padding: 27px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .register-heading h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <div class="register-card">

        <div class="register-heading">

            <div class="brand-name">CNBS</div>

            <h1>Create Your Account</h1>

            <p>
                Join your community and stay updated with
                neighbourhood announcements.
            </p>

        </div>

        <?php if ($success): ?>

            <div class="message success-message">
                <strong>Registration successful!</strong><br>
                Your CNBS account has been created.
                You can now log in using your email and password.
            </div>

            <a href="login.php" class="register-button"
               style="display:flex; align-items:center; justify-content:center; text-decoration:none;">
                Continue to Login
            </a>

        <?php else: ?>

            <?php if (!empty($errors)): ?>

                <div class="message error-message">
                    <strong>Please check the following:</strong>

                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= register_escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST" action="register.php" autocomplete="on">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= register_escape(csrf_token()) ?>"
                >

                <div class="form-row">

                    <div class="form-group">
                        <label for="first_name">First Name</label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            maxlength="100"
                            value="<?= register_escape($firstName) ?>"
                            placeholder="Enter first name"
                            autocomplete="given-name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            maxlength="100"
                            value="<?= register_escape($lastName) ?>"
                            placeholder="Enter last name"
                            autocomplete="family-name"
                            required
                        >
                    </div>

                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        value="<?= register_escape($email) ?>"
                        placeholder="example@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        maxlength="20"
                        value="<?= register_escape($phone) ?>"
                        placeholder="e.g. 0123456789"
                        autocomplete="tel"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        maxlength="72"
                        placeholder="Minimum 8 characters"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        minlength="8"
                        maxlength="72"
                        placeholder="Re-enter your password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="terms-row">

                    <input
                        type="checkbox"
                        id="terms"
                        name="terms"
                        value="1"
                        required
                    >

                    <label for="terms">
                        I agree to the
                        <a href="#" target="_blank">Terms and Conditions</a>
                        and understand the CNBS account registration requirements.
                    </label>

                </div>

                <button type="submit" class="register-button">
                    CREATE ACCOUNT
                </button>

            </form>

            <div class="login-link">
                Already have an account?
                <a href="login.php">Sign in here</a>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
