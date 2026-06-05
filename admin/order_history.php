<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['history_authorized'])) { header("Location: verify_history.php"); exit(); }
include '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Archive | Kigali Marriott</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); }
        
        .archive-container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .status-Confirmed { color: #28a745; font-weight: 700; }
        .status-Pending { color: #ffc107; font-weight: 700; }

        @media (max-width: 768px) {
            .header-box { flex-direction: column; gap: 20px; text-align: center; }
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<div class="archive-container animate-up">
    <div class="header-box">
        <div>
            <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: var(--p-gold); letter-spacing: 5px; text-transform: uppercase;">Transaction Archive</h1>
            <p style="color: var(--p-text-muted); font-size: 0.8rem; letter-spacing: 2px;">SECURE FINANCIAL RECORDS</p>
        </div>
        <div style="display: flex; gap: 15px;">
            <a href="export_history.php" class="glass-btn" style="background: #28a745; border: none; color: white;"><i class="ph ph-file-xls"></i> Export Excel</a>
            <a href="index.php" class="glass-btn"><i class="ph ph-house"></i> Dashboard</a>
        </div>
    </div>

    <div class="glass-card" style="padding: 40px; overflow-x: auto;">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Location</th>
                    <th>Total Settlement</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
                while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td style="color: var(--p-text-muted);"><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                        <td><strong style="color: var(--p-gold);">Table <?php echo $row['table_number']; ?></strong></td>
                        <td style="font-weight: 600;"><?php echo number_format($row['total_amount']); ?> RWF</td>
                        <td><i class="ph ph-credit-card" style="margin-right: 8px; color: var(--p-gold);"></i><?php echo $row['payment_method']; ?></td>
                        <td>
                            <span class="status-<?php echo $row['status']; ?>" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <p style="color: var(--p-text-muted); font-size: 0.7rem;">&copy; 2026 KIGALI MARRIOTT HOTEL &bull; SECURE MANAGEMENT INTERFACE</p>
    </div>
</div>

</body>
</html>