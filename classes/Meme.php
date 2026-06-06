<?php
class Meme {
    private $conn;
    private $table_name = "memes";

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. Upload logic (Requirement: Restrict types/size, Sanitize names)
    public function upload($userId, $title, $file, $tags) {
        $targetDir = "assets/uploads/";
        $fileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        
        // Sanitize file name with unique ID (Requirement #5)
        $newFileName = uniqid() . "." . $fileType; 
        $targetFilePath = $targetDir . $newFileName;

        // Validation (Requirement #4)
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if(!in_array($fileType, $allowTypes)) return "Error: Only JPG, PNG, GIF allowed.";
        if($file["size"] > 5000000) return "Error: File too large (Max 5MB).";

        if(move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            // Prepared Statement (Requirement #6)
            $query = "INSERT INTO " . $this->table_name . " (user_id, title, file_path) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$userId, $title, $newFileName]);
            $memeId = $this->conn->lastInsertId();

            // Handle N:N Relationship (Tags)
            if(!empty($tags)) {
                foreach($tags as $tagId) {
                    $tagQuery = "INSERT INTO meme_tags (meme_id, tag_id) VALUES (?, ?)";
                    $this->conn->prepare($tagQuery)->execute([$memeId, $tagId]);
                }
            }
            return true;
        }
        return "File upload failed.";
    }

    // 2. Fetch logic (Handles Search, Tags, and Like Counts)
    public function getAllMemes($search = "") {
        $searchTerm = "%" . strtolower($search) . "%";

        // IMPORTANT: The parentheses around the two LIKE conditions 
        // ensure that 'status = active' is applied to EVERYTHING.
        $query = "SELECT m.*, u.username, 
                (SELECT COUNT(*) FROM likes WHERE meme_id = m.id) as like_count,
                GROUP_CONCAT(DISTINCT t.tag_name) as tags 
                FROM memes m 
                JOIN users u ON m.user_id = u.id 
                LEFT JOIN meme_tags mt ON m.id = mt.meme_id
                LEFT JOIN tags t ON mt.tag_id = t.id
                WHERE (LOWER(m.title) LIKE ? OR LOWER(t.tag_name) LIKE ?) 
                AND m.status = 'active'
                GROUP BY m.id 
                ORDER BY m.id DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Like System (N:N Connection)
    public function toggleLike($userId, $memeId) {
    // 1. Check if user already liked this meme
    $check = $this->conn->prepare("SELECT * FROM likes WHERE user_id = ? AND meme_id = ?");
    $check->execute([$userId, $memeId]);
    
    if($check->rowCount() > 0) {
        // Already liked, so REMOVE it (Unlike)
        $query = "DELETE FROM likes WHERE user_id = ? AND meme_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$userId, $memeId]);
    } else {
        // Not liked, so ADD it
        $query = "INSERT INTO likes (user_id, meme_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$userId, $memeId]);
    }
}
}
?>