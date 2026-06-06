<?php 
require_once 'classes/Database.php';
require_once 'classes/Meme.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])) header("Location: login.php");

$database = new Database();
$db = $database->getConnection();
$meme = new Meme($db);

// Fetch tags for the checkboxes
$tagStmt = $db->query("SELECT * FROM tags");
$tagsList = $tagStmt->fetchAll(PDO::FETCH_ASSOC);

$msg = "";
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['meme_file'])) {
    $res = $meme->upload($_SESSION['user_id'], $_POST['title'], $_FILES['meme_file'], $_POST['tags'] ?? []);
    if($res === true) $msg = "Meme uploaded successfully!";
    else $msg = $res;
}
?>

<div class="form-container fade-in" style="max-width: 600px; margin: 30px auto;">
    <h2>Upload New Meme</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Meme Title" required>
        
        <label>Select Image:</label>
        <input type="file" name="meme_file" accept="image/*" required>

        <label>Tags (N:N Relationship):</label>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin: 10px 0;">
            <?php foreach($tagsList as $t): ?>
                <label style="background: rgba(255,255,255,0.1); padding: 5px 10px; border-radius: 5px;">
                    <input type="checkbox" name="tags[]" value="<?php echo $t['id']; ?>" style="width: auto;"> 
                    <?php echo $t['tag_name']; ?>
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn-main">Post Meme</button>
    </form>
    <p><?php echo $msg; ?></p>
</div>

<?php include 'includes/footer.php'; ?>