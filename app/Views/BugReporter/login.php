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
            font-size: 16px; /* Prevents automatic zoom on mobile browsers */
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
