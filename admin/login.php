<?php
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login | Kigali Marriott</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); }
        
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 50px;
            text-align: center;
        }

        .brand-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 40px;
            color: var(--p-gold);
        }

        .error-msg {
            background: rgba(180, 31, 58, 0.2);
            border-left: 4px solid var(--p-red);
            padding: 10px;
            margin-bottom: 20px;
            font-size: 0.8rem;
            color: #ff9999;
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<div class="glass-card login-card animate-up">
    <div class="brand-title">Staff Access</div>
    
    <?php if(isset($error)): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 20px; text-align: left;">
            <label style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; color: var(--p-text-muted); margin-left: 5px;">Username</label>
            <input type="text" name="username" class="glass-input" required autofocus>
        </div>
        
        <div style="margin-bottom: 30px; text-align: left;">
            <label style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; color: var(--p-text-muted); margin-left: 5px;">Password</label>
            <input type="password" name="password" class="glass-input" required>
        </div>

        <button type="submit" class="glass-btn primary" style="width: 100%; justify-content: center; padding: 15px;">
            Authenticate
        </button>
    </form>
    
    <div style="margin-top: 30px;">
        <a href="../index.php" style="color: var(--p-text-muted); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px;">&larr; Return to Portal</a>
    </div>
</div>

</body>
</html>