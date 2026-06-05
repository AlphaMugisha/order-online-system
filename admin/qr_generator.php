<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
include '../includes/db.php';

$baseUrl = "http://localhost/project2025_2/user/index.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Engine | Kigali Marriott</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1551218808-94e220e084d2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); }
        
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .qr-card {
            padding: 30px;
            text-align: center;
            transition: var(--p-transition);
        }
        .qr-card:hover { transform: translateY(-10px); border-color: var(--p-gold); }
        
        .qr-card img {
            background: white;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .qr-card h3 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--p-gold);
            font-size: 1.5rem;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white; color: black; }
            .premium-bg, .premium-overlay { display: none; }
            .qr-card { border: 1px solid #ccc; color: black; page-break-inside: avoid; background: white !important; backdrop-filter: none !important; box-shadow: none !important; }
            .qr-card h3 { color: black; }
            .qr-grid { display: block; }
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<div class="container animate-up">
    <div class="glass-card no-print" style="padding: 40px; text-align: center; margin-bottom: 40px;">
        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: var(--p-gold); letter-spacing: 5px; text-transform: uppercase;">QR Engine</h1>
        <p style="color: var(--p-text-muted); margin-bottom: 30px;">Generate high-resolution ordering station codes for guest tables.</p>
        
        <form method="GET" style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
            <input type="number" name="num_tables" class="glass-input" style="width: 150px;" value="<?php echo $_GET['num_tables'] ?? 5; ?>" min="1">
            <button type="submit" class="glass-btn primary">Generate Codes</button>
            <button type="button" onclick="window.print()" class="glass-btn"><i class="ph ph-printer"></i> Print Batch</button>
        </form>
        
        <div style="margin-top: 20px;">
            <a href="index.php" style="color: var(--p-text-muted); text-decoration: none; font-size: 0.8rem;">&larr; Back to Dashboard</a>
        </div>
    </div>

    <div class="qr-grid">
        <?php
        if (isset($_GET['num_tables'])) {
            $tables = $_GET['num_tables'];
            for ($i = 1; $i <= $tables; $i++) {
                $tableUrl = $baseUrl . "?table=" . $i;
                $qrUrl = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($tableUrl) . "&choe=UTF-8";
                echo "
                <div class='glass-card qr-card'>
                    <h3>TABLE $i</h3>
                    <img src='$qrUrl' alt='QR Code'>
                    <p style='font-size: 0.7rem; color: var(--p-text-muted); letter-spacing: 1px;'>SCAN TO ORDER</p>
                </div>";
            }
        }
        ?>
    </div>
</div>

</body>
</html>