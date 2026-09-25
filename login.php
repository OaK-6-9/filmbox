<?php
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim($_POST['login_input'] ?? '');
    $password   = $_POST['password'] ?? '';

    if (empty($loginInput) || empty($password)) {
        $error = "Please enter both username/email and password.";
    } else {
        // Search by username OR email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$loginInput, $loginInput]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Password verified
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username/email or password.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-md mx-auto my-12">
    <div class="bg-brandCard p-8 rounded-xl border border-gray-800 shadow-xl">
        <h1 class="text-2xl font-black text-white mb-2 text-center">Welcome Back</h1>
        <p class="text-xs text-brandText text-center mb-6">Log in to your FilmBox account</p>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 text-xs p-3 rounded-lg mb-4 text-center">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Username or Email</label>
                <input type="text" name="login_input" required value="<?= htmlspecialchars($_POST['login_input'] ?? '') ?>"
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-brandText mb-1 uppercase tracking-wider">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white focus:outline-none focus:border-brandGreen transition">
            </div>

            <button type="submit" class="w-full bg-brandGreen text-black font-bold text-sm py-3 rounded-lg hover:bg-green-400 transition mt-2">
                LOG IN
            </button>
        </form>

        <p class="text-xs text-brandText text-center mt-6">
            Don't have an account? <a href="register.php" class="text-brandGreen hover:underline">Sign up now</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>