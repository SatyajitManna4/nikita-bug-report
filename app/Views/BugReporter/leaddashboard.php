<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lead Dashboard</title>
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
            max-width: 1200px;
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

        button {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            color: #ffffff;
        }

        .btn-logout {
            background-color: #dc3545;
            font-size: 14px;
            padding: 10px 16px;
        }

        .btn-logout:hover {
            background-color: #b52a37;
        }

        .action-group {
            display: flex;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .btn-close {
            background-color: #28a745;
        }

        .btn-close:hover {
            background-color: #218838;
        }

        .btn-reopen {
            background-color: #e67e22;
        }

        .btn-reopen:hover {
            background-color: #cf6d17;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-top: 10px;
        }

        table {
            width: 100%;
            min-width: 950px; /* Keeps 10 columns readable on tablets and phones */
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

        /* Tablet & Mobile Screens */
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

            .btn-logout {
                width: 100%;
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
                <h1>LEAD DASHBOARD</h1>
                <h2>WELCOME <?= esc(session('username')) ?></h2>
            </div>
            <button type="button" class="btn-logout" onclick="window.location.href='<?= base_url('logout') ?>'">Logout</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Bugs_id</th>
                          <th>Bug Title</th>
                        <th>Step to Reproduce</th>
                        <th>Description</th>
                        <th>Severity</th>
                         <th>reopen_Reason</th>
                        <th>created_at</th>
                        <th>status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bugs as $bug): ?>
                        <tr>
                            <td><?= esc($bug['bugs_id']) ?></td>
                            <td><?= esc($bug['bugs_title']) ?></td>
                            <td><?= esc($bug['step_to_reproduce']) ?></td>
                            <td><?= esc($bug['description']) ?></td>
                            <td><?= esc($bug['severity']) ?></td>
                            <td><?= esc($bug['reopen_Reason'] ?? 'null') ?></td>
                            <td><?= esc($bug['created_at']) ?></td>
                            <td><?= esc($bug['status']) ?></td>
                            <td>
                                <div class="action-group">
                                    
                                    <button type="button" class="btn-close btn-action"
                                        data-status="<?= esc($bug['status']) ?>"
                                      data_url="<?= base_url('closeBug/' . $bug['bugs_id']) ?>">CLOSE</button>

                                    <button type="button" class="btn-reopen btn-action" 
                                    data-status="<?= esc($bug['status']) ?>"
                                   data_url="<?= base_url('reopenReason/' . $bug['bugs_id']) ?>">REOPEN</button>
                                 </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
             </table>
        </div>
    </div>
      <script>
        document.querySelectorAll('.btn-action').forEach(button => {
            button.addEventListener('click', function() {
                const status = this.getAttribute('data-status');
                const targetUrl = this.getAttribute('data_url');

                if (status !== 'FIXED') {
                    alert('Action denied: This bug is not yet fixed.');
                } else {
                    window.location.href = targetUrl;
                }
            });
        });

      
    </script>
</body>
</html>
