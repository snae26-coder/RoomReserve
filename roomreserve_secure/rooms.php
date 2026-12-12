<?php
require_once "config.php";
require_login();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $room_id = (int)($_POST["room_id"] ?? 0);
    $booking_date = trim($_POST["booking_date"] ?? "");
    $purpose = trim($_POST["purpose"] ?? "");
    $user_id = $_SESSION["user_id"];

    if ($room_id <= 0 || $booking_date === "" || $purpose === "") {
        $error = "Please complete all fields.";
    } else {
        // FIX (V1): Semak had maksimum 1 tempahan 'Active' bagi setiap pengguna
        $chk = mysqli_prepare($conn, "SELECT COUNT(*) AS active_count FROM bookings WHERE user_id = ? AND status = 'Active'");
        mysqli_stmt_bind_param($chk, "i", $user_id);
        mysqli_stmt_execute($chk);
        $row_chk = mysqli_fetch_assoc(mysqli_stmt_get_result($chk));

        if ((int)$row_chk["active_count"] >= 1) {
            $error = "Booking rejected: You already have an active booking (limit is 1 active booking).";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, room_id, booking_date, purpose, status) VALUES (?, ?, ?, ?, 'Active')");
            mysqli_stmt_bind_param($stmt, "iiss", $user_id, $room_id, $booking_date, $purpose);
            if (mysqli_stmt_execute($stmt)) {
                $message = "Booking confirmed!";
            } else {
                $error = "Failed to create booking.";
            }
        }
    }
}

$rooms = mysqli_query($conn, "SELECT id, room_name, capacity, status FROM rooms");
$room_photos = [
    "https://images.unsplash.com/photo-1517502884422-41eaead166d4?auto=format&fit=crop&w=900&q=80",
    "https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=900&q=80",
    "https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=900&q=80",
    "https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=80"
];
$room_tags = [
    ["Discussion Suite", "AV Ready"],
    ["Seminar Hall", "Dual Display"],
    ["Meeting Room", "Wi-Fi & Board"],
    ["Training Space", "Flexible Layout"]
];
$idx = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms — RoomReserve</title>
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
            <a class="nav-item is-active" href="rooms.php">Rooms</a>
            <a class="nav-item" href="my_bookings.php">My Bookings</a>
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
    <section class="hero-banner">
        <div>
            <h1>Book Your Space, Manage Your Time</h1>
            <p>Select a meeting room, discussion room, seminar hall, or training space and schedule your reservation.</p>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-label">Booking Limit</div>
            <div class="hero-stat-val">1 Active / User</div>
        </div>
    </section>

    <?php if ($message): ?>
        <div class="notice notice-ok"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="notice notice-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="booking-grid">
        <section>
            <div class="rooms-cards">
                <?php while ($r = mysqli_fetch_assoc($rooms)): ?>
                    <?php
                        $photo = $room_photos[$idx % count($room_photos)];
                        $tags = $room_tags[$idx % count($room_tags)];
                        $rid = (int)$r["id"];
                        $idx++;
                    ?>
                    <article class="room-card" data-room-id="<?= $rid ?>" onclick="selectRoom(<?= $rid ?>, this)">
                        <div class="room-media">
                            <span class="room-code-badge">SPACE #<?= $rid ?></span>
                            <img
                                src="<?= htmlspecialchars($photo) ?>"
                                alt="<?= htmlspecialchars($r["room_name"]) ?>"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="room-fallback">
                                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="4" width="18" height="12" rx="2"></rect>
                                    <path d="M8 20h8"></path>
                                    <path d="M12 16v4"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="room-body">
                            <div>
                                <div class="room-head-row">
                                    <h3 class="room-name"><?= htmlspecialchars($r["room_name"]) ?></h3>
                                    <span class="status-badge status-available"><?= htmlspecialchars($r["status"]) ?></span>
                                </div>
                                <div class="room-features" style="margin-top:10px;">
                                    <span class="feature-pill"><?= (int)$r["capacity"] ?> seats</span>
                                    <span class="feature-pill"><?= htmlspecialchars($tags[0]) ?></span>
                                    <span class="feature-pill"><?= htmlspecialchars($tags[1]) ?></span>
                                </div>
                            </div>
                            <div class="room-select-hint">Select space &rarr;</div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </section>

        <aside class="panel sticky-aside" style="margin-bottom:0;">
            <h2 class="panel-title">Reserve a Space</h2>
            <p class="panel-desc">Choose a room, date, and purpose to submit your booking.</p>

            <form method="POST">
                <div class="field">
                    <label for="room_id">Room / Space</label>
                    <select id="room_id" name="room_id" required>
                        <?php
                        mysqli_data_seek($rooms, 0);
                        while ($r = mysqli_fetch_assoc($rooms)):
                        ?>
                            <option value="<?= (int)$r["id"] ?>"><?= htmlspecialchars($r["room_name"]) ?> (<?= (int)$r["capacity"] ?> pax)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="booking_date">Booking Date</label>
                    <input id="booking_date" type="date" name="booking_date" value="2026-12-18" required>
                </div>

                <div class="field">
                    <label for="purpose">Purpose</label>
                    <input id="purpose" type="text" name="purpose" placeholder="e.g. Project briefing or training session" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Confirm Booking</button>
            </form>
        </aside>
    </div>
</main>

<script>
function selectRoom(id, cardEl) {
    const sel = document.getElementById("room_id");
    if (sel) {
        sel.value = String(id);
        sel.focus();
    }
    document.querySelectorAll(".room-card").forEach(c => c.classList.remove("is-selected"));
    if (cardEl) {
        cardEl.classList.add("is-selected");
    }
}
</script>
</body>
</html>