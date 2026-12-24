<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reopen Reason</title>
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
            max-width: 460px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            text-align: center;
            color: #333333;
            font-size: 22px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 12px;
            margin-bottom: 20px;
            word-break: break-word;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 6px 0;
        }

        label {
            display: block;
            font-weight: bold;
            color: #444444;
            font-size: 14px;
            margin-bottom: 8px;
        }

        textarea {
            width: 100%;
             min-height: 120px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
             font-size: 16px; 
            font-family: Arial, sans-serif;
            resize: vertical;
        }

        textarea:focus {
            border-color: #e67e22;
            outline: none;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        button {
            flex: 1;
             padding: 11px;
            border: none;
              border-radius: 4px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            color: #ffffff;
        }

        .btn-submit {
            background-color: #e67e22;
        }

        .btn-submit:hover {
            background-color: #cf6d17;
        }

        .btn-cancel {
            background-color: #6c757d;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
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
                font-size: 19px;
                margin-bottom: 15px;
            }

            .btn-group {
                flex-direction: column;
            }

            button {
                width: 100%;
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
        <h1>REOPEN BUG #<?= esc($bug['bugs_id']) ?></h1>
        <form action="<?= base_url('submitReason/' . $bug['bugs_id']) ?>" method="post">
            <?= csrf_field() ?>
            <table>
                <tr>
                    <td>
                        <label for="reopen_Reason">Reopen Reason:</label>
                        <textarea name="reopen_Reason" id="reopen_Reason" rows="6" placeholder="Enter reason for reopening..." required></textarea>
                         <div class="btn-group">
                            <button type="submit" class="btn-submit">Submit</button>
                            <button type="button" class="btn-cancel" onclick="window.location.href='<?= base_url('leaddashboard') ?>'">Cancel</button>
                        </div>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
