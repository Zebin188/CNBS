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

        .login-wrapper .brand {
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

        .login-wrapper .brand h1 {
            margin: 0;
            color: #292929;
            font-size: 25px;
            line-height: 1.25;
        }

        .login-wrapper .brand p {
            color: #777;
            font-size: 13px;
            font-weight: normal;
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

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            margin-bottom: 23px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #555;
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

            .login-wrapper .brand h1 {
                font-size: 21px;
            }

            .login-heading h2 {
                font-size: 20px;
            }

            .form-group input {
                padding: 12px;
                font-size: 16px;
            }

            .form-options {
                flex-wrap: wrap;
                gap: 8px;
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

        <form action="#" method="POST">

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
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Remember Me
                </label>

                <a href="#">Forgot Password?</a>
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
            ← Back to Homepage
        </a>

    </main>

</body>
</html>