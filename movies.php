<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Pagination settings
$limit = 24;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Total movies count
$totalStmt = $pdo->query("SELECT COUNT(*) FROM movies");
$totalMovies = $totalStmt->fetchColumn();
$totalPages = ceil($totalMovies / $limit);

// Fetch page results
$stmt = $pdo->prepare("SELECT * FROM movies ORDER BY release_year DESC, title ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$movies = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-4">
        <div>
            <h1 class="text-3xl font-black">All Movies</h1>
            <p class="text-xs text-brandText mt-1">Browsing <?= $totalMovies ?> top films</p>
        </div>
        <span class="text-xs text-brandText font-mono">Page <?= $page ?> of <?= $totalPages ?></span>
    </div>

    <!-- Movie Poster Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
        <?php foreach ($movies as $movie): ?>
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

    <!-- Pagination Controls -->
    <?php if ($totalPages > 1): ?>
        <div class="flex justify-center items-center gap-2 mt-10">
            <?php if ($page > 1): ?>
                <a href="movies.php?page=<?= $page - 1 ?>" class="px-4 py-2 bg-brandCard border border-gray-800 hover:border-brandGreen rounded text-xs font-bold transition">&larr; Previous</a>
            <?php endif; ?>

            <span class="px-4 py-2 text-xs font-mono text-brandText">Page <?= $page ?> / <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
                <a href="movies.php?page=<?= $page + 1 ?>" class="px-4 py-2 bg-brandCard border border-gray-800 hover:border-brandGreen rounded text-xs font-bold transition">Next &rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>seassss