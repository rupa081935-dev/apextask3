<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';
include 'includes/header.php';

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username)) {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }

    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username already taken.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            header('Location: index.php');
            exit;
        }
    }
}
?>

<h2>Register</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <p><?php echo $err; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" id="registerForm">
    <div class="mb-3">
        <label for="username" class="form-label">Username (min 3 characters):</label>
        <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
        <div class="invalid-feedback">Username must be at least 3 characters.</div>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password (min 6 characters):</label>
        <input type="password" name="password" id="password" class="form-control" required>
        <div class="invalid-feedback">Password must be at least 6 characters.</div>
    </div>
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
        <div class="invalid-feedback">Passwords do not match.</div>
    </div>
    <button type="submit" class="btn btn-primary">Register</button>
</form>

<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        let username = document.getElementById('username');
        let password = document.getElementById('password');
        let confirm = document.getElementById('confirm_password');
        let valid = true;

        username.setCustomValidity('');
        password.setCustomValidity('');
        confirm.setCustomValidity('');

        if (username.value.length < 3) {
            username.setCustomValidity('Username must be at least 3 characters.');
            valid = false;
        }
        if (password.value.length < 6) {
            password.setCustomValidity('Password must be at least 6 characters.');
            valid = false;
        }
        if (password.value !== confirm.value) {
            confirm.setCustomValidity('Passwords do not match.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            username.reportValidity();
            password.reportValidity();
            confirm.reportValidity();
        }
    });
</script>

<?php include 'includes/footer.php'; ?>