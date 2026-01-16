<?php
session_start();

// 1. Check if they are logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { 
    header("Location: login.php"); 
    exit(); 
}

// 2. Check if they have specifically authorized the history view
if (!isset($_SESSION['history_authorized']) || $_SESSION['history_authorized'] !== true) {
    header("Location: verify_history.php");
    exit();
}

include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Kigali Marriott | Transaction Archive</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* Official Marriott Brand Palette */
        :root { 
            --marriott-red: #B41F3A; 
            --chalkboard: #1C1C1C; 
            --slate: #4D4D4D;
            --linen: #F4F4F4; 
            --white: #FFFFFF;
        }

        body { 
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; 
            background: var(--linen); 
            margin: 0; 
            padding: 40px; 
            color: var(--chalkboard);
        }

        .container { 
            max-width: 1100px; 
            margin: auto; 
            background: var(--white); 
            padding: 30px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 4px solid var(--marriott-red);
        }

        .header-flex { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }

        h1 { 
            color: var(--marriott-red); 
            font-size: 1.4rem; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            margin: 0;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }

        th { 
            background: #f9f9f9; 
            color: var(--slate); 
            padding: 15px; 
            text-align: left; 
            font-size: 0.75rem; 
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
        }

        td { 
            padding: 15px; 
            border-bottom: 1px solid #eee; 
            font-size: 0.9rem;
        }

        .btn-excel { 
            background: #28a745; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 0.8rem; 
            border-radius: 4px;
            text-transform: uppercase;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            color: var(--slate);
            text-decoration: none;
            font-size: 0.85rem;
        }

        .btn-back:hover { text-decoration: underline; }

        .status-Confirmed { color: #155724; font-weight: bold; }
        .status-Pending { color: #856404; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-flex">
        <h1>Transaction Archive</h1>
        <a href="export_history.php" class="btn-excel">EXCEL EXPORT</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Table #</th>
                <th>Total Amount</th>
                <th>Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Pulling data from the database
            $res = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
            while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                    <td><strong>Table <?php echo $row['table_number']; ?></strong></td>
                    <td><?php echo number_format($row['total_amount']); ?> RWF</td>
                    <td><?php echo $row['payment_method']; ?></td>
                    <td>
                        <span class="status-<?php echo $row['status']; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="admin.php" class="btn-back">? Back to Staff Dashboard</a>
</div>

</body>
</html>