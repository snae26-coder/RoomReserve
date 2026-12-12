<?php
require_once "config.php";
require_login();

// FIX (V3): Semakan peranan 'admin' di server untuk GET dan POST
if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>403 Forbidden</title><link rel='stylesheet' href='style.css'></head><body><main class='page'><div class='panel'><h2 class='panel-title'>403 Forbidden</h2><div class='notice notice-err'>Access denied: Administrator privileges required.</div><a href='rooms.php' class='btn btn-ghost btn-xs' style='padding:9px 15px; font-size:0.86rem;'>&larr; Back to Rooms</a></div></main></body></html>";
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $room_name = trim($_POST["room_name"] ?? "");
    $capacity = (int)($_POST["capacity"] ?? 0);

    if ($room_name !== "" && $capacity > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO rooms (room_name, capacity, status) VALUES (?, ?, 'Available')");
        mysqli_stmt_bind_param($stmt, "si", $room_name, $capacity);
        mysqli_stmt_execute($stmt);
        $msg = "Room added successfully by administrator.";
    }
}

$rooms = mysqli_query($conn, "SELECT id, room_name, capacity, status FROM rooms ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — RoomReserve</title>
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
            <a class="nav-item" href="my_bookings.php">My Bookings</a>
            <a class="nav-item is-active" href="admin_dashboard.php">Admin</a>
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
    <section class="hero-banner">
        <div>
            <h1>Space &amp; Room Directory</h1>
            <p>Manage meeting rooms, discussion rooms, seminar halls, and training spaces.</p>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-label">Management</div>
            <div class="hero-stat-val">Admin Console</div>
        </div>
    </section>

    <?php if ($msg): ?>
        <div class="notice notice-ok"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="booking-grid">
        <section class="panel" style="margin-bottom:0;">
            <h2 class="panel-title">Registered Spaces</h2>
            <p class="panel-desc">All spaces currently available for reservation.</p>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Space Name</th>
                            <th>Capacity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($r = mysqli_fetch_assoc($rooms)): ?>
                        <tr>
                            <td><strong>#<?= (int)$r["id"] ?></strong></td>
                            <td><strong><?= htmlspecialchars($r["room_name"]) ?></strong></td>
                            <td><?= (int)$r["capacity"] ?> seats</td>
                            <td><span class="status-badge status-available"><?= htmlspecialchars($r["status"]) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="panel sticky-aside" style="margin-bottom:0;">
            <h2 class="panel-title">Add New Space</h2>
            <p class="panel-desc">Register a new room or hall to the system.</p>

            <form method="POST">
                <div class="field">
                    <label for="room_name">Space Name</label>
                    <input id="room_name" type="text" name="room_name" placeholder="e.g. Training Room A" required>
                </div>

                <div class="field">
                    <label for="capacity">Capacity</label>
                    <input id="capacity" type="number" name="capacity" value="20" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Add Space</button>
            </form>
        </aside>
    </div>
</main>
</body>
</html>