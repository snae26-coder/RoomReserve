<?php
require_once "config.php";
require_login();

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_id"])) {
    $cancel_id = (int)$_POST["cancel_id"];
    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $cancel_id, $user_id);
    mysqli_stmt_execute($stmt);
    header("Location: my_bookings.php");
    exit;
}

$stmt = mysqli_prepare($conn, "
    SELECT b.id, r.room_name, b.booking_date, b.purpose, b.status
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$bookings = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings — RoomReserve</title>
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
            <h1 style="margin:0 0 4px; font-size:1.65rem; font-weight:800; letter-spacing:-0.025em;">My Bookings</h1>
            <p style="margin:0; color:var(--muted);">View your scheduled rooms, inspect details, or cancel active reservations.</p>
        </div>
        <a href="rooms.php" class="btn btn-primary btn-xs" style="padding:10px 16px; font-size:0.86rem;">+ New Booking</a>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($bookings)): ?>
                    <?php
                        $isCancelled = strtolower($row["status"]) === "cancelled";
                        $badgeCls = $isCancelled ? "status-cancelled" : "status-active";
                    ?>
                    <tr>
                        <td><strong>#<?= (int)$row["id"] ?></strong></td>
                        <td><strong><?= htmlspecialchars($row["room_name"]) ?></strong></td>
                        <td><?= htmlspecialchars($row["booking_date"]) ?></td>
                        <td><?= htmlspecialchars($row["purpose"]) ?></td>
                        <td><span class="status-badge <?= $badgeCls ?>"><?= htmlspecialchars($row["status"]) ?></span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-ghost btn-xs" href="view_booking.php?id=<?= (int)$row["id"] ?>">View</a>
                                <?php if ($row["status"] === "Active"): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="cancel_id" value="<?= (int)$row["id"] ?>">
                                        <button type="submit" class="btn btn-danger-soft btn-xs">Cancel</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>