<?php 
require_once 'classes/Database.php';
require_once 'classes/User.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if($user->login($_POST['email'], $_POST['password'])) {
        header("Location: index.php");
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<div class="form-container fade-in" style="max-width: 400px; margin: 50px auto;">
    <h2>Welcome Back</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <?php if(isset($error)) echo "<p>$error</p>"; ?>
</div>

<?php include 'includes/footer.php'; ?>