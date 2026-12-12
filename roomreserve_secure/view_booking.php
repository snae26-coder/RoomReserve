<?php
require_once "config.php";
require_login();

$booking_id = (int)($_GET["id"] ?? 0);
$current_user_id = (int)$_SESSION["user_id"];
$current_role = $_SESSION["role"];

$stmt = mysqli_prepare($conn, "
    SELECT b.id, b.user_id, u.username AS owner_name, r.room_name, b.booking_date, b.purpose, b.status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    WHERE b.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $booking_id);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// FIX (V2): Semak pemilikan rekod (atau peranan admin)
$is_owner = $booking && ((int)$booking["user_id"] === $current_user_id || $current_role === "admin");
if ($booking && !$is_owner) {
    http_response_code(403);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Detail — RoomReserve</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div class="brand-group">
            <a class="brand-logo" href="rooms.php">
                <span class="brand-mark">R</span>
                <span>RoomReserve</span>
            </a>
            <span class="mode-pill mode-sec">Secure</span>
        </div>

        <nav class="nav-menu">
            <a class="nav-item" href="rooms.php">Rooms</a>
            <a class="nav-item is-active" href="my_bookings.php">My Bookings</a>
            <?php if ($_SESSION["role"] === "admin"): ?>
                <a class="nav-item" href="admin_dashboard.php">Admin</a>
            <?php endif; ?>
        </nav>

        <div class="account-box">
            <div class="account-chip">
                <span><?= htmlspecialchars($_SESSION["username"]) ?></span>
                <span class="role-tag"><?= htmlspecialchars($_SESSION["role"]) ?></span>
            </div>
            <a class="btn-signout" href="logout.php">Logout</a>
        </div>
    </div>
</header>

<main class="page">
    <div style="margin-bottom:22px; display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap;">
        <div>
            <h1 style="margin:0 0 4px; font-size:1.65rem; font-weight:800; letter-spacing:-0.025em;">Reservation Details</h1>
            <p style="margin:0; color:var(--muted);">Reference #<?= (int)$booking_id ?></p>
        </div>
        <a href="my_bookings.php" class="btn btn-ghost btn-xs" style="padding:10px 16px; font-size:0.86rem;">&larr; Back</a>
    </div>

    <div class="panel">
        <?php if (!$booking): ?>
            <div class="notice notice-err" style="margin-bottom:0;">Booking record not found.</div>
        <?php elseif (!$is_owner): ?>
            <div class="notice notice-err" style="margin-bottom:0;">403 Access Denied: You are not authorised to view this booking record.</div>
        <?php else: ?>
            <?php
                $isCancelled = strtolower($booking["status"]) === "cancelled";
                $badgeCls = $isCancelled ? "status-cancelled" : "status-active";
            ?>
            <div class="detail-hero">
                <div class="detail-visual">
                    <svg width="58" height="58" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                        <path d="M8 20h8"></path>
                        <path d="M12 16v4"></path>
                    </svg>
                </div>
                <div>
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <span class="status-badge <?= $badgeCls ?>"><?= htmlspecialchars($booking["status"]) ?></span>
                        <span style="font-size:0.84rem; color:var(--muted); font-weight:700;">BOOKING #<?= (int)$booking["id"] ?></span>
                    </div>
                    <h2 style="margin:8px 0 6px; font-size:1.45rem; font-weight:800;"><?= htmlspecialchars($booking["room_name"]) ?></h2>
                    <p style="margin:0; color:var(--ink-body); font-size:0.95rem;"><?= htmlspecialchars($booking["purpose"]) ?></p>
                </div>
            </div>

            <div class="meta-grid">
                <div class="meta-box">
                    <div class="meta-label">Reserved By</div>
                    <div class="meta-val"><?= htmlspecialchars($booking["owner_name"]) ?></div>
                </div>
                <div class="meta-box">
                    <div class="meta-label">Booking Date</div>
                    <div class="meta-val"><?= htmlspecialchars($booking["booking_date"]) ?></div>
                </div>
                <div class="meta-box">
                    <div class="meta-label">Status</div>
                    <div class="meta-val"><?= htmlspecialchars($booking["status"]) ?></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>