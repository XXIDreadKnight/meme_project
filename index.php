<?php 
require_once 'classes/Database.php';
require_once 'classes/Meme.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();
$meme = new Meme($db);
$search = $_GET['search'] ?? "";
$allMemes = $meme->getAllMemes($search);

// Handle like click (Simple version for speed)
if(isset($_GET['like_id']) && isset($_SESSION['user_id'])) {
    $meme->toggleLike($_SESSION['user_id'], $_GET['like_id']);
    // Keeps the search results active after the page reload
    header("Location: index.php?search=" . urlencode($_GET['search'] ?? ''));
    exit();
}

?>

<!-- Search Form (Requirement: Forms) -->
<form method="GET" style="max-width:500px; margin: 0 auto 30px auto; display:flex; gap:10px;">
    <input type="text" name="search" placeholder="Search by title or tag..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="btn-main" style="width:100px;">Search</button>
</form>


<header style="text-align: center; padding: 40px 0;">
    <h1 style="font-size: 3rem; margin-bottom: 10px;">The Vault</h1>
    <p style="color: var(--accent);">Your daily dose of internet culture.</p>
</header>

<div class="gallery">
    <?php foreach($allMemes as $m): ?>
        <!-- Dynamic Glow Requirement -->
        <?php 
            // Generate a random HSL color for each meme card
            $hue = ($m['id'] * 45) % 360; 
            $card_color = "hsl($hue, 70%, 50%)";
        ?>
        <div class="meme-card" style="--card-glow: <?php echo $card_color; ?>;">
            
            <div style="height: 250px; background: #000; display: flex; align-items: center; justify-content: center; border-radius: 10px; overflow: hidden;">
                <img src="assets/uploads/<?php echo $m['file_path']; ?>" 
                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>

            <h3><?php echo htmlspecialchars($m['title']); ?></h3>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top: 10px;">
                <span style="font-weight: bold; color: #ff5252;">❤️ <?php echo $m['like_count']; ?></span>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php?like_id=<?php echo $m['id']; ?>&search=<?php echo urlencode($search); ?>" 
                    class="like-btn" 
                    style="text-decoration:none; background: rgba(255,255,255,0.1); padding: 5px 12px; border-radius: 20px; color: white; transition: 0.2s;">
                    👍 Like
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="tags" style="margin-top:10px;">
                <?php 
                $tags = explode(',', $m['tags']);
                foreach($tags as $t) {
                    if($t) echo "<span class='tag-badge'>#$t</span>";
                }
                ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>