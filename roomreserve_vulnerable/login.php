<?php
require_once "config.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && $password === $user["password"]) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: rooms.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — RoomReserve</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-shell">
    <section class="auth-visual">
        <div class="brand-logo" style="color:#ffffff;">
            <span class="brand-mark" style="background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22);">R</span>
            <span>RoomReserve</span>
        </div>

        <div>
            <span class="mode-pill mode-vuln">Vulnerable</span>
            <h1 class="auth-tagline">Book Your Space, Manage Your Time</h1>
            <p class="auth-subcopy">Streamlined reservation management for meeting rooms, discussion suites, seminar halls, and training spaces.</p>

            <ul class="space-highlights">
                <li>&#10003; Meeting &amp; Discussion Rooms</li>
                <li>&#10003; Seminar Halls &amp; Training Spaces</li>
                <li>&#10003; Clear Schedule &amp; Booking Control</li>
            </ul>
        </div>

        <div style="font-size:0.82rem; color:#cbd5e1;">
            RoomReserve &bull; Space &amp; Room Reservation System
        </div>
    </section>

    <section class="auth-form-pane">
        <div class="auth-card-minimal">
            <h2 style="margin:0 0 6px; font-size:1.5rem; font-weight:800; letter-spacing:-0.02em; color:var(--navy-900);">Sign in</h2>
            <p style="margin:0 0 22px; color:var(--muted); font-size:0.89rem;">Enter your credentials to access room reservations.</p>

            <?php if ($error): ?>
                <div class="notice notice-err"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" placeholder="Enter your username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>

            <div class="demo-credentials">
                <strong>Test Accounts:</strong><br>
                User: <b>ali</b> / <code>123456</code> &bull; <b>siti</b> / <code>123456</code><br>
                Admin: <b>admin</b> / <code>admin123</code>
            </div>
        </div>
    </section>
</div>
</body>
</html>