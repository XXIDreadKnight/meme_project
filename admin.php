<?php 
require_once 'classes/Database.php';
include 'includes/header.php';

// 1. Protection: Only Admin and Moderator can access this page
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'moderator')) {
    die("<div class='container'><h2>Access Denied.</h2><p>You do not have permission to view this page.</p><a href='index.php' class='btn-main'>Go Home</a></div>");
}

$database = new Database();
$db = $database->getConnection();

// --- LOGIC HANDLING ---

// Delete Meme (ONLY ADMIN)
if (isset($_GET['delete_meme']) && $_SESSION['role'] === 'admin') {
    $id = $_GET['delete_meme'];
    $stmt = $db->prepare("DELETE FROM memes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?msg=Deleted");
}

// Update Meme Status (ADMIN & MODERATOR)
if (isset($_GET['toggle_status'])) {
    $id = $_GET['toggle_status'];
    $current = $_GET['curr'];
    $newStatus = ($current == 'active') ? 'hidden' : 'active';
    $stmt = $db->prepare("UPDATE memes SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
    header("Location: admin.php");
}

// Write to File (ONLY ADMIN - Requirement #6)
if (isset($_POST['save_note']) && $_SESSION['role'] === 'admin') {
    $admin_name = $_SESSION['username'];
    $target_user = $_POST['user_target'];
    $note = $_POST['admin_note'];
    $logEntry = "[" . date("Y-m-d H:i:s") . "] Admin: $admin_name | Target: $target_user | Note: $note" . PHP_EOL;
    
    file_put_contents("logs/user_notes.txt", $logEntry, FILE_APPEND);
    $fileMsg = "Note saved to system file.";
}

// Fetch Data
$memes = $db->query("SELECT m.*, u.username FROM memes m JOIN users u ON m.user_id = u.id")->fetchAll(PDO::FETCH_ASSOC);
$users = $db->query("SELECT username FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container fade-in">
    <h1>Dashboard (Role: <?php echo ucfirst($_SESSION['role']); ?>)</h1>

    <!-- SECTION: Manage Memes (Requirement #3) -->
    <section class="form-container" style="margin-bottom: 30px;">
        <h2>Content Management</h2>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #444; color: var(--accent);">
                    <th>Meme Title</th>
                    <th>Uploaded By</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($memes as $m): ?>
                <tr style="border-bottom: 1px solid #222;">
                    <td><?php echo htmlspecialchars($m['title']); ?></td>
                    <td><?php echo htmlspecialchars($m['username']); ?></td>
                    <td>
                        <span style="color: <?php echo $m['status']=='active'?'#4caf50':'#f44336'; ?>">
                            <?php echo strtoupper($m['status']); ?>
                        </span>
                    </td>
                    <td>
                        <!-- Both Admin and Mod can toggle status -->
                        <a href="admin.php?toggle_status=<?php echo $m['id']; ?>&curr=<?php echo $m['status']; ?>" style="color: #2196f3; text-decoration:none;">[Toggle Status]</a>
                        
                        <!-- ONLY Admin can delete (Requirement #3) -->
                        <?php if($_SESSION['role'] === 'admin'): ?>
                             | <a href="admin.php?delete_meme=<?php echo $m['id']; ?>" onclick="return confirm('Confirm Delete?')" style="color: #ff5252; text-decoration:none;">[Delete]</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <!-- SECTION: Admin Logs (ONLY ADMIN - Requirement #6) -->
    <?php if($_SESSION['role'] === 'admin'): ?>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <section class="form-container">
            <h2>Write Admin Note</h2>
            <form method="POST">
                <label>Select User to Note:</label>
                <select name="user_target" required>
                    <?php foreach($users as $u): ?>
                        <option value="<?php echo $u['username']; ?>"><?php echo $u['username']; ?></option>
                    <?php endforeach; ?>
                </select>
                <textarea name="admin_note" placeholder="Write internal audit note..." required style="width:100%; height:100px; background:#111; color:white; border:1px solid #333; border-radius:10px; padding:10px; margin-top:10px;"></textarea>
                <button type="submit" name="save_note" class="btn-main" style="margin-top:10px;">Log to File</button>
            </form>
            <?php if(isset($fileMsg)) echo "<p style='color:#4caf50'>$fileMsg</p>"; ?>
        </section>

        <section class="form-container">
            <h2>System Logs (File View)</h2>
            <div style="background: #000; padding: 15px; border-radius: 10px; height: 230px; overflow-y: scroll; font-family: monospace; font-size: 0.85rem; border: 1px solid #333;">
                <?php 
                    if(file_exists("logs/user_notes.txt")) {
                        echo nl2br(htmlspecialchars(file_get_contents("logs/user_notes.txt")));
                    } else {
                        echo "No logs found in logs/user_notes.txt";
                    }
                ?>
            </div>
        </section>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>