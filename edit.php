<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';
include 'includes/header.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

if ($post['user_id'] != $_SESSION['user_id']) {
    die("You are not authorized to edit this post.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title)) {
        $errors[] = 'Title is required.';
    } elseif (strlen($title) > 255) {
        $errors[] = 'Title cannot exceed 255 characters.';
    }

    if (empty($content)) {
        $errors[] = 'Content is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $stmt->execute([$title, $content, $id]);
        header('Location: index.php');
        exit;
    }
} else {
    $title = $post['title'];
    $content = $post['content'];
}
?>

<h2>Edit Post</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <p><?php echo $err; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" id="editForm">
    <div class="mb-3">
        <label for="title" class="form-label">Title:</label>
        <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required maxlength="255">
        <div class="invalid-feedback">Title is required and cannot exceed 255 characters.</div>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Content:</label>
        <textarea name="content" id="content" class="form-control" rows="10" required><?php echo htmlspecialchars($content); ?></textarea>
        <div class="invalid-feedback">Content is required.</div>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

<script>
    document.getElementById('editForm').addEventListener('submit', function(e) {
        let title = document.getElementById('title');
        let content = document.getElementById('content');
        let valid = true;

        title.setCustomValidity('');
        content.setCustomValidity('');

        if (!title.value.trim()) {
            title.setCustomValidity('Title is required.');
            valid = false;
        }
        if (!content.value.trim()) {
            content.setCustomValidity('Content is required.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            title.reportValidity();
            content.reportValidity();
        }
    });
</script>

<?php include 'includes/footer.php'; ?>