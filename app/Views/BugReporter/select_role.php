<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Role</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 32px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card h2 {
            font-size: 22px;
            color: #1f2937;
            margin-bottom: 8px;
            text-align: center;
        }

        .card p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
            text-align: center;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        select {
            width: 100%;
            padding: 10px 12px;
            font-size: 15px;
            color: #1f2937;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-bottom: 20px;
            outline: none;
            transition: border-color 0.2s;
        }

        select:focus {
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            background-color: #2563eb;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Complete Your Setup</h2>
        <p>Select your role to continue to your dashboard</p>

        <form action="<?= base_url('save-role') ?>" method="post">
            <?= csrf_field() ?>
            <label for="role">Choose Your Role:</label>
            <select name="role" id="role" required>
                <option value="REPORTER">REPORTER</option>
                <option value="DEVELOPER">DEVELOPER</option>
                <option value="LEAD">LEAD</option>
            </select>
            <button type="submit">Continue</button>
        </form>
    </div>
</body>
</html>
