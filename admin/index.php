<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Dashboard | Kigali Marriott</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1517433367423-c7e5b0f35086?ixlib=rb-1.2.1&auto=format&fit=crop&w=1400&q=80'); }
        
        .admin-nav {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-container { max-width: 1300px; margin: 30px auto; padding: 0 40px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            padding: 30px;
            text-align: center;
            border-left: 4px solid var(--p-gold);
        }
        .stat-card h3 { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; color: var(--p-text-muted); margin-bottom: 10px; }
        .stat-card p { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; color: var(--p-gold); font-weight: 600; }

        .section-header {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--p-gold);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .action-badge {
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .badge-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; border: 1px solid #ffc107; }
        .badge-confirmed { background: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid #28a745; }

        .btn-action {
            padding: 8px 15px;
            font-size: 0.7rem;
            border-radius: 6px;
        }

        @media (max-width: 768px) {
            .admin-nav { padding: 20px; flex-direction: column; gap: 15px; }
            .dashboard-container { padding: 0 20px; }
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<nav class="admin-nav animate-up">
    <div style="font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; letter-spacing: 4px; text-transform: uppercase;">
        Staff Portal
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="qr_generator.php" class="glass-btn"><i class="ph ph-qr-code"></i> QR Engine</a>
        <a href="verify_history.php" class="glass-btn"><i class="ph ph-archive"></i> Archives</a>
        <a href="../logout.php" class="glass-btn primary"><i class="ph ph-sign-out"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container">
    
    <?php
    $today = date('Y-m-d');
    $sales_query = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at) = '$today' AND status = 'Confirmed'");
    $daily_total = $sales_query->fetch_assoc()['total'] ?? 0;
    $pending_query = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'Pending'");
    $pending_count = $pending_query->fetch_assoc()['count'] ?? 0;
    ?>
    
    <div class="stats-grid animate-up delay-1">
        <div class="glass-card stat-card">
            <h3>Daily Revenue</h3>
            <p><?php echo number_format($daily_total); ?> RWF</p>
        </div>
        <div class="glass-card stat-card" style="border-left-color: var(--p-red);">
            <h3>Active Requests</h3>
            <p><?php echo $pending_count; ?></p>
        </div>
        <div class="glass-card stat-card">
            <h3>Guest Satisfaction</h3>
            <p>98%</p>
        </div>
    </div>

    <div class="glass-card animate-up delay-2" style="padding: 40px; margin-bottom: 40px;">
        <div class="section-header">
            <i class="ph-bold ph-bell-ringing"></i> Active Guest Orders
        </div>
        <div style="overflow-x: auto;">
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Selection</th>
                        <th>Total</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Execution</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT o.*, GROUP_CONCAT(CONCAT(d.item_name, ' (', d.item_temp, ')') SEPARATOR ', ') as items 
                            FROM orders o 
                            JOIN order_details d ON o.id = d.order_id 
                            GROUP BY o.id ORDER BY o.id DESC LIMIT 10";
                    $res = $conn->query($sql);
                    while($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="color:var(--p-gold)">#<?php echo $row['table_number']; ?></strong></td>
                            <td style="max-width: 300px;"><?php echo $row['items']; ?></td>
                            <td><?php echo number_format($row['total_amount']); ?> RWF</td>
                            <td><i class="ph ph-wallet" style="margin-right:5px"></i><?php echo $row['payment_method']; ?></td>
                            <td>
                                <span class="action-badge <?php echo ($row['status'] == 'Pending') ? 'badge-pending' : 'badge-confirmed'; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="confirm.php?id=<?php echo $row['id']; ?>" class="glass-btn primary btn-action">Confirm</a>
                                <?php else: ?>
                                    <i class="ph-fill ph-check-circle" style="color: var(--p-gold); font-size: 1.5rem;"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px;" class="animate-up delay-3">
        <div class="glass-card" style="padding: 30px;">
            <div class="section-header" style="font-size: 1.4rem;">Add Menu Item</div>
            <form action="add_product.php" method="POST">
                <input type="text" name="item_name" class="glass-input" placeholder="Item Name" required style="margin-bottom: 15px;">
                <input type="number" name="item_price" class="glass-input" placeholder="Price (RWF)" required style="margin-bottom: 15px;">
                <select name="item_category" class="glass-input" style="margin-bottom: 20px;">
                    <option value="Food">Culinary</option>
                    <option value="Drink">Beverage</option>
                </select>
                <button type="submit" class="glass-btn primary" style="width: 100%; justify-content: center;">Add to Menu</button>
            </form>
        </div>

        <div class="glass-card" style="padding: 30px;">
            <div class="section-header" style="font-size: 1.4rem;">Menu Inventory</div>
            <div style="max-height: 400px; overflow-y: auto;">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Control</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $items = $conn->query("SELECT * FROM resto_bar_items ORDER BY id DESC");
                        while($item = $items->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td style="font-size: 0.7rem; color: var(--p-text-muted);"><?php echo $item['category']; ?></td>
                                <td>
                                    <span style="color: <?php echo ($item['is_available']) ? '#28a745' : '#dc3545'; ?>; font-weight: 700; font-size: 0.7rem;">
                                        <?php echo ($item['is_available']) ? 'IN STOCK' : 'OUT'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="toggle_status.php?id=<?php echo $item['id']; ?>&current=<?php echo $item['is_available']; ?>" class="glass-btn" style="padding: 5px;"><i class="ph ph-arrows-counter-clockwise"></i></a>
                                        <a href="delete_product.php?id=<?php echo $item['id']; ?>" class="glass-btn" style="padding: 5px; color: var(--p-red);" onclick="return confirm('Remove permanently?')"><i class="ph ph-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>