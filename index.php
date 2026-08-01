<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$isLoggedIn = isset($_SESSION['user_id']);
$recentLogs = [];

if ($isLoggedIn) {
    // Fetch ONLY the logged-in user's recent activity
    $stmt = $pdo->prepare("
        SELECT r.*, m.title, m.release_year, m.poster_url, m.director, m.id AS movie_id 
        FROM reviews r 
        JOIN movies m ON r.movie_id = m.id 
        WHERE r.user_id = ? 
        ORDER BY r.watched_date DESC 
        LIMIT 6
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recentLogs = $stmt->fetchAll();
}

// Fetch general movies for the catalog showcase
$featuredStmt = $pdo->query("SELECT * FROM movies ORDER BY release_year DESC LIMIT 12");
$featuredMovies = $featuredStmt->fetchAll();
?>

<div class="max-w-6xl mx-auto space-y-10">

    <?php if (!$isLoggedIn): ?>
        <!-- Welcome Banner for Logged Out Visitors -->
        <div class="bg-gradient-to-r from-gray-900 via-brandCard to-gray-900 border border-gray-800 p-8 rounded-2xl text-center shadow-xl">
            <h1 class="text-4xl font-black text-white mb-3 tracking-tight">
                Track films you've watched. <br><span class="text-brandGreen">Save those you want to see.</span>
            </h1>
            <p class="text-xs text-brandText max-w-lg mx-auto mb-6">
                Your personal film diary. Log reviews, rate movies, and build your collection.
            </p>
            <div class="flex justify-center gap-4">
                <a href="register.php" class="bg-brandGreen text-black font-black text-xs px-6 py-3 rounded-lg hover:bg-green-400 transition uppercase tracking-wider">
                    Create Account
                </a>
                <a href="login.php" class="bg-gray-800 text-white font-bold text-xs px-6 py-3 rounded-lg hover:bg-gray-700 transition uppercase tracking-wider">
                    Sign In
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Logged-In User's Personal Activity Section -->
        <section>
            <div class="flex justify-between items-center mb-4 border-b border-gray-800 pb-2">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span>Your Recent Activity</span>
                </h2>
                <a href="profile.php" class="text-xs text-brandGreen font-semibold hover:underline">View Full Diary &rarr;</a>
            </div>

            <?php if (empty($recentLogs)): ?>
                <div class="bg-brandCard p-8 rounded-xl border border-gray-800 text-center">
                    <p class="text-brandText text-sm mb-3">You haven't logged any movies in this account yet.</p>
                    <a href="movies.php" class="inline-block bg-brandGreen text-black font-bold text-xs px-4 py-2 rounded-lg hover:bg-green-400 transition">
                        Browse & Log a Film
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach ($recentLogs as $log): ?>
                        <div class="bg-brandCard p-3.5 rounded-xl border border-gray-800 flex gap-3.5 items-center hover:border-gray-700 transition">
                            <a href="movie.php?id=<?= $log['movie_id'] ?>" class="flex-shrink-0">
                                <img src="<?= htmlspecialchars($log['poster_url']) ?>" alt="Poster" class="w-14 h-20 object-cover rounded-lg shadow">
                            </a>
                            <div class="min-w-0 flex-grow">
                                <h3 class="font-bold text-sm text-white truncate">
                                    <a href="movie.php?id=<?= $log['movie_id'] ?>" class="hover:text-brandGreen transition">
                                        <?= htmlspecialchars($log['title']) ?>
                                    </a>
                                </h3>
                                <p class="text-[11px] text-brandText mt-0.5"><?= $log['release_year'] ?></p>
                                <div class="flex items-center gap-2 mt-2">
                                    <?= renderStars($log['rating']) ?>
                                    <?php if ($log['liked']): ?><span class="text-xs">❤️</span><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- Movie Catalog Showcase -->
    <section>
        <div class="flex justify-between items-center mb-4 border-b border-gray-800 pb-2">
            <h2 class="text-xl font-bold text-white">Popular Films</h2>
            <a href="movies.php" class="text-xs text-brandText hover:text-white transition">Browse All &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            <?php foreach ($featuredMovies as $movie): ?>
                <a href="movie.php?id=<?= $movie['id'] ?>" class="group block bg-brandCard rounded-xl overflow-hidden border border-gray-800 hover:border-brandGreen transition duration-200 shadow-md">
                    <div class="aspect-[2/3] overflow-hidden bg-gray-900">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="Poster" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-2.5">
                        <h3 class="font-bold text-xs truncate text-white group-hover:text-brandGreen transition"><?= htmlspecialchars($movie['title']) ?></h3>
                        <p class="text-[10px] text-brandText mt-0.5"><?= $movie['release_year'] ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<?php require_once 'includes/footer.php'; ?>