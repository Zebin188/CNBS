<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | CNBS</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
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
            padding: 35px 20px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            padding: 38px 42px;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .register-wrapper .brand {
            display: block;
            text-align: center;
            margin-bottom: 25px;
            color: #292929;
        }

        .brand-logo {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 60px;
            height: 60px;
            background: #292929;
            color: #d6b77c;
            border-radius: 12px;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .register-wrapper .brand h1 {
            margin: 0;
            color: #292929;
            font-size: 24px;
            line-height: 1.25;
        }

        .register-wrapper .brand p {
            color: #777;
            font-size: 13px;
            font-weight: normal;
            margin-top: 7px;
        }

        .register-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-heading h2 {
            color: #292929;
            margin-bottom: 8px;
        }

        .register-heading p {
            color: #777;
            font-size: 14px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-group {
            flex: 1;
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d0d0d0;
            border-radius: 7px;
            font-size: 14px;
            color: #292929;
            outline: none;
            background: #ffffff;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #c5a46d;
            box-shadow: 0 0 0 2px rgba(197, 164, 109, 0.15);
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #666;
            font-size: 13px;
            margin: 5px 0 22px;
            line-height: 1.5;
        }

        .terms input {
            margin-top: 3px;
            flex-shrink: 0;
        }

        .terms a {
            color: #967744;
            text-decoration: none;
            font-weight: bold;
        }

        .terms a:hover {
            text-decoration: underline;
        }

        .register-btn {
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

        .register-btn:hover {
            background: #c5a46d;
            color: #292929;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            color: #666;
            font-size: 14px;
        }

        .login-link a {
            color: #967744;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        .back-home:hover {
            color: #967744;
        }

        @media (max-width: 520px) {
            body {
                padding: 14px;
            }

            .register-wrapper {
                padding: 28px 20px;
                border-radius: 12px;
            }

            .register-wrapper .brand h1 {
                font-size: 21px;
            }

            .register-heading h2 {
                font-size: 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .form-group input,
            .form-group select {
                padding: 12px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <main class="register-wrapper">

        <div class="brand">
            <div class="brand-logo">CNBS</div>
            <h1>Community Notice Board</h1>
            <p>Stay Connected. Stay Informed.</p>
        </div>

        <div class="register-heading">
            <h2>Create Your Account</h2>
            <p>Join your community and stay updated.</p>
        </div>

        <form action="#" method="POST">

            <div class="form-row">

                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        placeholder="First name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        placeholder="Last name"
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
                    placeholder="Enter your email address"
                    required
                >
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Account Type</label>
                <select id="role" name="role" required>
                    <option value="">Select account type</option>
                    <option value="resident">Resident</option>
                    <option value="manager">Community Manager</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                    minlength="8"
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                    minlength="8"
                >
            </div>

            <label class="terms">
                <input type="checkbox" name="terms" required>
                <span>
                    I agree to the
                    <a href="#">Terms and Conditions</a>
                    and confirm that my information is accurate.
                </span>
            </label>

            <button type="submit" class="register-btn">
                Create Account
            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Login here</a>
        </div>

        <a href="index.php" class="back-home">
            ← Back to Homepage
        </a>

    </main>

</body>
</html>