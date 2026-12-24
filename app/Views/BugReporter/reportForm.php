<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report a Bug</title>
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
            padding: 30px 15px;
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
            max-width: 520px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            text-align: center;
            color: #333333;
            font-size: 24px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        /* Error box styles */
        .error-box {
            background-color: #fdf2f2;
            border: 1px solid #e5a9a9;
            border-left: 4px solid #c53030;
            color: #9b2c2c;
            border-radius: 4px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .error-box li {
            margin-bottom: 4px;
        }

        .error-box li:last-child {
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px 4px;
            vertical-align: top;
        }

        td:first-child {
            width: 35%;
            padding-top: 16px;
        }

        label {
            font-weight: bold;
            color: #444444;
            font-size: 14px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 9px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-size: 16px; /* Prevents automatic zoom on mobile browsers */
            font-family: Arial, sans-serif;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #0066cc;
            outline: none;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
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

        /* Mobile Screens */
        @media (max-width: 540px) {
            body {
                padding: 15px 12px;
                align-items: flex-start;
            }

            .container {
                padding: 20px 18px;
            }

            h1 {
                font-size: 20px;
                margin-bottom: 14px;
            }

            /* Stack labels above inputs and textareas */
            table, tbody, tr, td {
                display: block;
                width: 100%;
            }

            td:first-child {
                width: 100%;
                padding: 8px 0 4px 0;
            }

            td:last-child {
                padding: 0 0 10px 0;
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
        <h1>REPORT A BUG</h1>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="error-box">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('reporterdashboard') ?>" method="POST">
            <?= csrf_field() ?>
            <table>
                <tr>
                    <td><label for="bugs_title">Bug Title</label></td>
                    <td><input name="bugs_title" type="text" id="bugs_title" placeholder="Enter bug title" value="<?= esc(old('bugs_title')) ?>"></td>
                </tr>
                <tr>
                    <td><label for="description">Description</label></td>
                    <td><textarea name="description" id="description" placeholder="Describe the bug..."><?= esc(old('description')) ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="step_to_reproduce">Step to Reproduce</label></td>
                    <td><textarea name="step_to_reproduce" id="step_to_reproduce" placeholder="1. Go to...
2. Click on..."><?= esc(old('step_to_reproduce')) ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="severity">Severity</label></td>
                    <td>
                        <select name="severity" id="severity">
                            <option value="">Select severity</option>
                            <option value="LOW" <?= old('severity') === 'LOW' ? 'selected' : '' ?>>LOW</option>
                            <option value="MEDIUM" <?= old('severity') === 'MEDIUM' ? 'selected' : '' ?>>MEDIUM</option>
                            <option value="HIGH" <?= old('severity') === 'HIGH' ? 'selected' : '' ?>>HIGH</option>
                            <option value="CRITICAL" <?= old('severity') === 'CRITICAL' ? 'selected' : '' ?>>CRITICAL</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit">SUBMIT</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
