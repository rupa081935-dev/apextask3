<?php
require_once 'config/database.php';
include 'includes/header.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo '<div class="alert alert-danger">Post not found.</div>';
    include 'includes/footer.php';
    exit;
}
?>

<h2><?php echo htmlspecialchars($post['title']); ?></h2>
<p class="text-muted">By <?php echo htmlspecialchars($post['username']); ?> on <?php echo date('M d, Y', strtotime($post['created_at'])); ?></p>
<div class="mt-4">
    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
</div>
<a href="index.php" class="btn btn-secondary mt-4">Back to Home</a>

<?php include 'includes/footer.php'; ?>