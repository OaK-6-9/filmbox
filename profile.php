<?php
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Support viewing own profile or another user's public profile
$profile_username = trim($_GET['user'] ?? $_SESSION['username']);

// Fetch user details
$userStmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$userStmt->execute([$profile_username]);
$profileUser = $userStmt->fetch();

if (!$profileUser) {
    die("<div class='text-center py-12 text-brandText'>User not found.</div>");
}

$isOwner = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $profileUser['id']);

// Fetch ONLY this user's logged reviews
$stmt = $pdo->prepare("
    SELECT r.*, m.title, m.release_year, m.poster_url, m.director, m.id AS movie_id 
    FROM reviews r 
    JOIN movies m ON r.movie_id = m.id 
    WHERE r.user_id = ? 
    ORDER BY r.watched_date DESC
");
$stmt->execute([$profileUser['id']]);
$userLogs = $stmt->fetchAll();

// Calculate user statistics
$totalFilms = count($userLogs);
$totalLikes = array_reduce($userLogs, fn($carry, $item) => $carry + ($item['liked'] ? 1 : 0), 0);
$avgRating  = $totalFilms > 0 ? number_format(array_sum(array_column($userLogs, 'rating')) / $totalFilms, 1) : '0.0';

require_once 'includes/header.php';
?>

<div class="max-w-5xl mx-auto">
    
    <!-- User Profile Banner -->
    <div class="bg-brandCard p-6 rounded-xl border border-gray-800 mb-8 shadow-md flex justify-between items-center flex-wrap gap-4">
        <div>
            <span class="text-xs uppercase font-bold text-brandGreen tracking-widest block mb-1">
                <?= $isOwner ? 'Your Personal Diary' : 'User Profile' ?>
            </span>
            <h1 class="text-3xl font-black text-white">@<?= htmlspecialchars($profileUser['username']) ?></h1>
            <p class="text-xs text-brandText mt-1">Member since <?= date('M Y', strtotime($profileUser['created_at'])) ?></p>
        </div>

        <!-- Personal Stats Bar -->
        <div class="flex items-center gap-6 bg-gray-900/80 border border-gray-800 px-6 py-3 rounded-xl">
            <div class="text-center">
                <span class="block text-lg font-black text-white"><?= $totalFilms ?></span>
                <span class="text-[10px] text-brandText uppercase tracking-wider">Films</span>
            </div>
            <div class="h-6 w-px bg-gray-800"></div>
            <div class="text-center">
                <span class="block text-lg font-black text-white"><?= $totalLikes ?></span>
                <span class="text-[10px] text-brandText uppercase tracking-wider">Likes</span>
            </div>
            <div class="h-6 w-px bg-gray-800"></div>
            <div class="text-center">
                <span class="block text-lg font-black text-yellow-400">★ <?= $avgRating ?></span>
                <span class="text-[10px] text-brandText uppercase tracking-wider">Avg Rating</span>
            </div>
        </div>
    </div>

    <!-- User's Private/Personal Log Feed -->
    <h2 class="text-xl font-bold mb-4 border-b border-gray-800 pb-2">
        <?= $isOwner ? 'My Logged Films' : 'Logged Films' ?>
    </h2>

    <?php if (empty($userLogs)): ?>
        <div class="bg-brandCard p-12 rounded-xl border border-gray-800 text-center">
            <p class="text-brandText text-sm mb-4">No films logged in this account yet.</p>
            <?php if ($isOwner): ?>
                <a href="movies.php" class="bg-brandGreen text-black font-bold text-xs px-4 py-2 rounded-lg hover:bg-green-400 transition">
                    Browse & Log Your First Film
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($userLogs as $log): ?>
                <div class="bg-brandCard p-4 rounded-xl border border-gray-800 flex gap-4 hover:border-gray-700 transition">
                    <a href="movie.php?id=<?= $log['movie_id'] ?>" class="flex-shrink-0 group">
                        <img src="<?= htmlspecialchars($log['poster_url']) ?>" class="w-20 h-28 object-cover rounded-lg shadow-md group-hover:scale-105 transition" alt="Poster">
                    </a>

                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-base text-white">
                                    <a href="movie.php?id=<?= $log['movie_id'] ?>" class="hover:text-brandGreen transition">
                                        <?= htmlspecialchars($log['title']) ?>
                                    </a>
                                    <span class="text-xs font-normal text-brandText ml-1">(<?= $log['release_year'] ?>)</span>
                                </h3>
                                <span class="text-[11px] text-brandText">Logged on <?= date('M j, Y', strtotime($log['watched_date'])) ?></span>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-1.5">
                                    <?= renderStars($log['rating']) ?>
                                    <?php if ($log['liked']): ?><span>❤️</span><?php endif; ?>
                                </div>

                                <!-- Delete option for the owner of the log -->
                                <?php if ($isOwner): ?>
                                    <form action="delete_log.php" method="POST" onsubmit="return confirm('Delete this log?');">
                                        <input type="hidden" name="review_id" value="<?= $log['id'] ?>">
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-400 hover:underline transition">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($log['review_text'])): ?>
                            <p class="text-xs text-gray-200 mt-3 bg-gray-900/60 p-3 rounded-lg border border-gray-800/80 leading-relaxed">
                                "<?= htmlspecialchars($log['review_text']) ?>"
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>