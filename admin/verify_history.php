<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }

$error = "";
$history_password = "manager2025"; 

if (isset($_POST['access_history'])) {
    if ($_POST['h_pass'] === $history_password) {
        $_SESSION['history_authorized'] = true;
        header("Location: order_history.php");
        exit();
    } else {
        $error = "Access Denied: Invalid Authorization Code";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Check | Kigali Marriott</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1512428559087-560fa5ceab42?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); }
        
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 50px;
            text-align: center;
        }

        .shield-icon {
            font-size: 3.5rem;
            color: var(--p-gold);
            margin-bottom: 20px;
            filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.3));
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<div class="glass-card auth-card animate-up">
    <div class="shield-icon">
        <i class="ph-fill ph-shield-star"></i>
    </div>
    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 10px; color: var(--p-gold);">Manager Authorization</h2>
    <p style="color: var(--p-text-muted); font-size: 0.8rem; margin-bottom: 30px;">This archive contains sensitive financial data. Please enter the manager's security code to proceed.</p>
    
    <?php if($error): ?>
        <div style="background: rgba(180, 31, 58, 0.2); border-left: 4px solid var(--p-red); padding: 10px; margin-bottom: 20px; font-size: 0.8rem; color: #ff9999;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="password" name="h_pass" class="glass-input" placeholder="Manager Security Code" required autofocus style="text-align: center; font-size: 1.2rem; letter-spacing: 5px;">
        <button type="submit" name="access_history" class="glass-btn primary" style="width: 100%; justify-content: center; margin-top: 25px; padding: 15px;">
            Authorize Access
        </button>
    </form>
    
    <div style="margin-top: 30px;">
        <a href="index.php" style="color: var(--p-text-muted); text-decoration: none; font-size: 0.8rem;">&larr; Return to Dashboard</a>
    </div>
</div>

</body>
</html>