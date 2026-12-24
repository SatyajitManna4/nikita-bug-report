<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Reporting System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url("<?= base_url('Images/background.jpg') ?>");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            font-size: 15px;
            min-height: 100vh;
            color: #222222;
        }

        #heading {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background-color: #0066cc;
            color: #ffffff;
            padding: 15px 30px;
        }

        h3 {
            font-size: 26px;
        }

        #twoBtn {
            display: flex;
            gap: 10px;
        }

        .headBtn {
            font-size: 15px;
            background-color: #ffffff;
            color: #0066cc;
            border: none;
            font-weight: bold;
        }

        .headBtn:hover {
            background-color: #e6f0ff;
        }

        img {
            height: 100px;
            width: 100px;
            display: block;
            margin: 50px auto 0 auto;
            object-fit: contain;
        }

        #main {
            text-align: center;
            margin: 35px auto 40px auto;
            padding: 0 20px;
            max-width: 650px;
        }

        #bodyPart {
            font-size: 46px;
            margin-bottom: 15px;
        }

        button {
            cursor: pointer;
            padding: 11px 24px;
            border-radius: 8px;
            font-size: 16px;
            border: 1px solid #0066cc;
            background-color: #0066cc;
            color: #ffffff;
            font-weight: bold;
        }

        button:hover {
            background-color: #0052a3;
        }

        h2 {
            margin-bottom: 15px;
            font-size: 22px;
        }

        p {
            margin-bottom: 15px;
            font-size: 16px;
        }

        .action-btn {
            min-width: 180px;
        }

        /* Mobile Screens */
        @media (max-width: 600px) {
            #heading {
                flex-direction: column;
                text-align: center;
                padding: 15px 15px;
            }

            h3 {
                font-size: 22px;
            }

            #twoBtn {
                width: 100%;
                justify-content: center;
            }

            .headBtn {
                flex: 1;
                max-width: 140px;
                padding: 9px 12px;
            }

            img {
                height: 80px;
                width: 80px;
                margin-top: 30px;
            }

            #main {
                margin-top: 25px;
                padding: 0 15px;
            }

            #bodyPart {
                font-size: 30px;
            }

            h2 {
                font-size: 18px;
            }

            p {
                font-size: 15px;
            }

            .action-btn {
                width: 100%;
                max-width: 280px;
            }
        }
    </style>
</head>
<body>
    <div id="heading">
        <h3>Bug Reporting System</h3>
        <div id="twoBtn">
            <button type="button" onclick="window.location.href='<?= base_url() ?>'" class="headBtn">Home</button>
            <button type="button" onclick="window.location.href='<?= base_url('loginForm') ?>'" class="headBtn">Login</button>
        </div>
    </div>

    <img src="<?= base_url('Images/image.png') ?>" alt="Bug Reporting Logo">

    <div id="main">
        <h1 id="bodyPart">Bug Reporting System</h1>
        <h2>Report . Track . Resolve</h2>
        <p>A simple system to report and manage Software bugs</p>
        <button type="button" class="action-btn" onclick="window.location.href='<?= base_url('loginForm') ?>'">Sign In</button>
        <p>-----OR-----</p>
        <button type="button" class="action-btn" onclick="window.location.href='<?= base_url('signUpForm') ?>'">Sign Up</button>
    </div>
</body>
</html>
