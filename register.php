<?php 
require_once 'classes/Database.php';
require_once 'classes/User.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $res = $user->register($_POST['username'], $_POST['email'], $_POST['password']);
    if($res === true) {
        header("Location: login.php?msg=registered");
    } else {
        $message = $res;
    }
}
?>

<div class="form-container fade-in" style="max-width: 400px; margin: 50px auto;">
    <h2>Join the Vault</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required minlength="6">
        <button type="submit" class="btn-main">Register</button>
    </form>
    <p style="color: red;"><?php echo $message; ?></p>
</div>

<?php include 'includes/footer.php'; ?>