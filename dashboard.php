<?php
require 'session.php';
require 'db.php';

// Handle logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$user_email = '';

if (isset($_SESSION['user_id'])) {
    $sql = "SELECT email FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        $user_email = $user['email'];
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>

<h1>Welcome to my site</h1>

<?php if ($user_email): ?>
    <p>Logged in as: <?php echo htmlspecialchars($user_email, ENT_QUOTES, 'UTF-8'); ?></p>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit" name="logout">Logout</button>
    </form>
<?php else: ?>
    <a href="login.php"><button>Login</button></a>
<?php endif; ?>

</body>
</html>
