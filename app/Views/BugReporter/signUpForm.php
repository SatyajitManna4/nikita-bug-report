<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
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
            max-width: 420px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            text-align: center;
            color: #333333;
            font-size: 24px;
        }

        ul {
            background-color: #ffe6e6;
            border: 1px solid #ff9999;
            color: #cc0000;
            padding: 10px 25px;
            border-radius: 4px;
            font-size: 14px;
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

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px 8px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input:focus,
        select:focus {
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

        /* Styling for the last row */
        .login-redirect {
            text-align: center;
            padding-top: 12px;
            font-size: 14px;
            color: #555555;
        }

        .login-redirect p {
            margin: 0;
            display: inline;
        }

        .login-redirect a {
            color: #0066cc;
            font-weight: bold;
            text-decoration: none;
            margin-left: 4px;
        }

        .login-redirect a:hover {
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
            .login-redirect {
                padding-top: 10px;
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
        <h1>SignUp</h1>

        <?php if (session()->getFlashData('errors')): ?>
            <ul>
                <?php foreach (session()->getFlashData('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="<?= base_url('signUp') ?>" method="POST">
            <?= csrf_field() ?>
            <table>
                <tr>
                    <td><label for="role">Role:</label></td>
                    <td>
                        <select name="role" id="role">
                            <option value="">Choose Role</option>
                            <option value="REPORTER" <?= old('role')==='REPORTER' ? 'selected' : '' ?>>REPORTER</option>
                            <option value="DEVELOPER" <?= old('role')==='DEVELOPER' ? 'selected' : '' ?>>DEVELOPER</option>
                            <option value="LEAD" <?= old('role')==='LEAD' ? 'selected' : '' ?>>LEAD</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="username">UserName:</label></td>
                    <td><input type="text" name="username" id="username" value="<?= esc(old('username')) ?>" placeholder="Enter username"></td>
                </tr>
                <tr>
                    <td><label for="email">Work email:</label></td>
                    <td><input type="email" name="email" id="email" value="<?= esc(old('email')) ?>" placeholder="Enter email"></td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td><input type="password" name="password" id="password" value="<?= esc(old('password')) ?>" placeholder="Enter password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit">SignUp</button>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="login-redirect">
                        <p>Already have an account?</p>
                        <a href="<?= base_url('loginForm') ?>">Login now</a>
                    </td>
                 </tr>
            </table>
        </form>
    </div>
</body>
</html>
