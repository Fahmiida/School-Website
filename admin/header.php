<?php
include("../config/db.php");


if (!isset($_SESSION['admin_id'], $_SESSION['token'])) {
    header("Location: login.php");
    exit;
}

$admin_username = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
$token = $_SESSION['token'] ?? '';
$expireAt = $_SESSION['expire_at'] ?? time() + 3600;  
?>

<div class="sticky top-0 bg-white shadow p-4 rounded-lg mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-semibold text-gray-800">Welcome, <?= $admin_username; ?></h1>
    <div class="flex items-center space-x-4">
        <span class="text-red-600 font-bold">Time left: <span id="time-left"></span> s</span>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded flex items-center">
            🔓 Logout
        </a>
    </div>
</div>

<script>

(function() {
    const expireAt = <?= $expireAt; ?>;
    const timeLeftSpan = document.getElementById('time-left');

    function logoutCountdown() {
        const now = Math.floor(Date.now() / 1000);
        const timeLeft = expireAt - now;
        if (timeLeft <= 0) {
            window.location.href = 'logout.php';
        } else {
            timeLeftSpan.textContent = timeLeft;
            setTimeout(logoutCountdown, 1000);
        }
    }

    logoutCountdown();
})();
</script>
