<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }

$error = "";
// Set your desired History Password here
$history_password = "manager2025"; 

if (isset($_POST['access_history'])) {
    if ($_POST['h_pass'] === $history_password) {
        $_SESSION['history_authorized'] = true;
        header("Location: order_history.php");
        exit();
    } else {
        $error = "Invalid Manager Password. Access Denied.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Security Check | Marriott Kigali</title>
    <style>
        :root { --marriott-red: #B41F3A; --chalkboard: #1C1C1C; --linen: #F4F4F4; }
        body { font-family: Arial, sans-serif; background: var(--linen); display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-top: 5px solid var(--marriott-red); box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; width: 350px; }
        h2 { font-size: 1rem; color: var(--chalkboard); text-transform: uppercase; letter-spacing: 1px; }
        input { width: 100%; padding: 12px; margin: 20px 0; border: 1px solid #ddd; box-sizing: border-box; }
        button { background: var(--marriott-red); color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-weight: bold; text-transform: uppercase; }
        .error { color: var(--marriott-red); font-size: 0.8rem; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Manager Authorization</h2>
        <p style="font-size: 0.8rem; color: #666;">Please enter the password to view full transaction history.</p>
        <form method="POST">
            <input type="password" name="h_pass" placeholder="Enter Password" required autofocus>
            <button type="submit" name="access_history">Authorize Access</button>
            <?php if($error) echo "<div class='error'>$error</div>"; ?>
        </form>
        <br>
        <a href="admin.php" style="font-size: 0.75rem; color: #999; text-decoration: none;">Return to Dashboard</a>
    </div>
</body>
</html>