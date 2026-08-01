<?php
require_once 'config/db.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $error = "Username or Email is already taken.";
        } else {
            // Hash password and save user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

            if ($insert->execute([$username, $email, $hashedPassword])) {
                // Auto login after registration
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;

                header("Location: index.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto my-12">
    <div class="bg-brandCard p-8 rounded-xl border border-gray-800 shadow-xl">
        <h1 class="text-2xl font-black text-white mb-2 text-center">Create Account</h1>
        <p class="text-xs text-brandText text-center mb-6">Join FilmBox to log movies and share reviews</p>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 text-xs p-3 rounded-lg mb-4 text-center">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Username</label>
                <input type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Email</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Confirm Password</label>
                <input type="password" name="confirm_password" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <button type="submit" class="w-full bg-brandGreen text-black font-bold text-sm py-3 rounded-lg hover:bg-green-400 transition mt-2">
                SIGN UP
            </button>
        </form>

        <p class="text-xs text-brandText text-center mt-6">
            Already have an account? <a href="login.php" class="text-brandGreen hover:underline">Log in here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>