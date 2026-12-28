<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background-image: url("<?= base_url('Images/background.jpg') ?>");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px 15px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background-color: #ffffff;
            padding: 25px 30px;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            text-align: center;
            color: #333333;
            font-size: 24px;
        }
        #flash_message {
            background-color: #e6ffed;
            border: 1px solid #99e6b3;
            color: #1a7f37;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }
        .error-box {
            background-color: #ffe6e6;
            border: 1px solid #ff9999;
            color: #cc0000;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 8px 4px;
        }
        td:first-child {
            width: 35%;
        }
        label {
            font-weight: bold;
            color: #444444;
            font-size: 14px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 8px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-size: 16px;
        }
        input:focus {
            border-color: #0066cc;
            outline: none;
        }
        button[type="submit"] {
            width: 100%;
            padding: 11px;
            background-color: #0066cc;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 8px;
        }
        button[type="submit"]:hover {
            background-color: #0052a3;
        }

        /* Google Sign-In Divider & Button Styles */
        .divider-row td {
            padding: 12px 4px 6px 4px;
            text-align: center;
            color: #888888;
            font-size: 13px;
            position: relative;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }
        .divider span {
            padding: 0 10px;
            font-weight: bold;
            color: #777777;
        }
        .google-row td {
            padding: 6px 4px 12px 4px;
            width: 100%;
        }
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            background-color: #ffffff;
            color: #3c4043;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .google-btn:hover {
            background-color: #f8f9fa;
            border-color: #d2e3fc;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .google-btn:active {
            background-color: #eeeeee;
        }
        .google-icon {
            width: 18px;
            height: 18px;
        }

        .signup-row td {
            padding-top: 14px;
            border-top: 1px solid #eeeeee;
            text-align: center;
        }
        .signup-row p {
            margin: 0;
            font-size: 14px;
            color: #555555;
            display: inline;
        }
        .signup-row a {
            color: #0066cc;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            margin-left: 5px;
        }
        .signup-row a:hover {
            text-decoration: underline;
            color: #0052a3;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px 12px;
                align-items: flex-start;
            }
            .container {
                padding: 20px 18px;
            }
            h1 {
                font-size: 20px;
            }
            table, tbody, tr, td {
                display: block;
                width: 100%;
            }
            td:first-child {
                width: 100%;
                padding: 8px 0 3px 0;
            }
            td:last-child {
                padding: 0 0 8px 0;
            }
            .divider-row td {
                padding: 10px 0 6px 0;
            }
            .google-row td {
                padding: 4px 0 12px 0;
            }
            .signup-row td {
                padding-top: 14px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    <div class="container">
        <?php if (session()->getFlashData('status')): ?>
            <div id="flash_message">
                <?= esc(session()->getFlashData('status')) ?>
            </div>
            <script>
                setTimeout(function() {
                    let alertBox = document.getElementById('flash_message');
                    if (alertBox) {
                        alertBox.style.opacity = "0";
                        alertBox.style.transition = "opacity 0.5s ease";
                        setTimeout(() => alertBox.remove(), 500);
                    }
                }, 3000);
            </script>
        <?php endif; ?>

        <h1>Sign In</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-box">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <?= csrf_field() ?>
            <table>
                <tr>
                    <td><label for="email">Work email:</label></td>
                    <td><input type="email" name="email" id="email" value="<?= esc(old('email')) ?>" placeholder="Enter email" required></td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td><input type="password" name="password" id="password" placeholder="Enter password" required></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit">Login</button>
                    </td>
                </tr>

                <!-- OR Divider -->
                <tr class="divider-row">
                    <td colspan="2">
                        <div class="divider"><span>OR</span></div>
                    </td>
                </tr>

                <!-- Google Sign In Button -->
                <tr class="google-row">
                    <td colspan="2">
                        <a href="<?= base_url('google/login') ?>" class="google-btn">
                            <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://w3.org">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            <span>Sign in with Google</span>
                        </a>
                    </td>
                </tr>

                <tr class="signup-row">
                    <td colspan="2">
                        <p>Don't have an account?</p>
                        <a href="<?= base_url('signUpForm') ?>">Sign Up</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
