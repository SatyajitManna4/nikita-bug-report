<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporter Dashboard</title>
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
            padding: 30px 20px;
            min-height: 100vh;
            color: #333333;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 25px 30px;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        #flash_message {
            background-color: #e6ffed;
            border: 1px solid #99e6b3;
            color: #1a7f37;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #222222;
        }

        h2 {
            margin: 0;
            font-size: 16px;
            font-weight: normal;
            color: #666666;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            color: #ffffff;
        }

        .btn-primary {
            background-color: #0066cc;
        }

        .btn-primary:hover {
            background-color: #0052a3;
        }

        .btn-logout {
            background-color: #dc3545;
        }

        .btn-logout:hover {
            background-color: #b52a37;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-top: 10px;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #dcdcdc;
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #0066cc;
            color: #ffffff;
            font-weight: bold;
            white-space: nowrap;
        }

        tr:nth-child(even) {
            background-color: #f9fbfd;
        }

        tr:hover {
            background-color: #f1f5fa;
        }

        .empty-msg {
            text-align: center;
            color: #666666;
            font-size: 16px;
            padding: 30px 0;
        }

        
        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .container {
                padding: 18px 15px;
            }

            h1 {
                font-size: 20px;
            }

            h2 {
                font-size: 14px;
            }

            .header-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .actions {
                width: 100%;
            }

            .actions button {
                flex: 1;
                text-align: center;
            }

            th, td {
                padding: 8px 10px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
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

        window.addEventListener('pageshow', function(event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            window.location.reload();
        }
    });
            </script>
        <?php endif; ?>

        <div class="header-bar">
            <div>
                <h1>REPORTER DASHBOARD</h1>
                <h2>WELCOME <?= esc(session('username')) ?></h2>
            </div>
            <div class="actions">
                <button type="button" class="btn-primary" onclick="window.location.href='<?= base_url('reportForm') ?>'">Report New Bug</button>
                <button type="button" class="btn-logout" onclick="window.location.href='<?= base_url('logout') ?>'">Logout</button>
            </div>
        </div>

        <?php if (!empty($bugs)): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Bugs_id</th>
                             <th>Bug Title</th>
                             <th>Step to Reproduce</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Severity</th>
                             <th>reporter_id</th>
                            <th>created_at</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bugs as $bug): ?>
                            <tr>
                                 <td><?= esc($bug['bugs_id']) ?></td>
                                 <td><?= esc($bug['bugs_title']) ?></td>
                                <td><?= esc($bug['step_to_reproduce']) ?></td>
                                 <td><?= esc($bug['description']) ?></td>
                                 <td><?= esc($bug['status']) ?></td>
                                <td><?= esc($bug['severity']) ?></td>
                                <td><?= esc($bug['reporter_id']) ?></td>
                                <td><?= esc($bug['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-msg">No Bugs Submitted yet</p>
        <?php endif; ?>
    </div>
</body>
</html>
