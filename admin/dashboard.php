<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'], $_SESSION['token'], $_SESSION['expire_at'])) {
    header("Location: login.php");
    exit;
}

if (time() > $_SESSION['expire_at']) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <?php include("adminsidebar.php"); ?>


    <div class="ml-64 p-6">
        <?php include("header.php"); ?>

<!-- Notices Section -->
<div id="notices" class="bg-white p-6 rounded-lg shadow mb-8">
    <!-- Header with title (left) + button (right) -->
    <div class="flex items-center justify-between mb-6 border-b pb-2">
        <h2 class="text-3xl font-extrabold text-blue-600 drop-shadow-md">
            Notices
        </h2>
        <button 
            onclick="toggleSection('noticeForm')" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Add Notice
        </button>
    </div>

    <!-- Hidden Form -->
    <div id="noticeForm" class="hidden mb-6">
        <form action="add_notice.php" method="POST" class="space-y-4">
            <textarea name="notice_text" placeholder="Enter notice" 
                class="w-full px-4 py-2 border rounded-lg" required></textarea>
            <input type="text" name="download_link" placeholder="Optional download link" 
                class="w-full px-4 py-2 border rounded-lg">
            <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Save Notice
            </button>
        </form>
    </div>

    <h2 class="text-xl font-semibold my-4">All Notices</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2 text-left">ID</th>
                    <th class="border px-4 py-2 text-left">Notice</th>
                    <th class="border px-4 py-2 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM notices ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr class='hover:bg-gray-100'>
                            <td class='border px-4 py-2'>{$row['id']}</td>
                            <td class='border px-4 py-2'>{$row['notice_text']}</td>
                            <td class='border px-4 py-2'>
                                <a href='delete_notice.php?id={$row['id']}' class='text-red-600 hover:underline'>Delete</a>
                            </td>
                          </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center py-4'>No notices found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>



<!-- Pride Section (same layout as Notices) -->
<div id="our-pride" class="bg-white p-6 rounded-lg shadow mb-8">
    <!-- Header with title (left) + button (right) -->
    <div class="flex items-center justify-between mb-6 border-b pb-2">
        <h2 class="text-3xl font-extrabold text-blue-600 drop-shadow-md">
            Our Pride
        </h2>
        <button 
            onclick="toggleSection('prideForm')" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Update Pride
        </button>
    </div>

    <!-- Hidden Pride Forms (appear under the header when toggled) -->
    <div id="prideForm" class="hidden mb-6">
        <?php
        $sql = "SELECT * FROM pride ORDER BY id ASC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <form action="update_pride.php" method="POST" enctype="multipart/form-data" class="mb-6 border p-4 rounded">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                <label class="block font-bold mb-1">Title:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($row['title']); ?>" class="w-full border p-2 mb-2 rounded">

                <label class="block font-bold mb-1">Description:</label>
                <textarea name="description" class="w-full border p-2 mb-2 rounded"><?= htmlspecialchars($row['description']); ?></textarea>

                <label class="block font-bold mb-1">Image (browse to replace):</label>
                <input type="file" name="image" class="mb-2">
                <img src="uploadimage/<?= htmlspecialchars($row['image']); ?>" class="w-32 h-20 object-cover mb-2">

                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Save Update</button>
            </form>
        <?php
            endwhile;
        else:
            echo '<p class="text-gray-500">No pride entries found.</p>';
        endif;
        ?>
    </div>
</div>

<!-- Toggle helper (define only if not already defined) -->
<script>
if (typeof toggleSection !== 'function') {
    function toggleSection(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('hidden');
        // optional: smooth scroll into view when opening
        if (!el.classList.contains('hidden')) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}
</script>



<?php include("footer.php"); ?>
    



</body>

</html>