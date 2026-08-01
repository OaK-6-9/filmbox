<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$query = trim($_GET['q'] ?? '');
$movies = [];

if (!empty($query)) {
    // Search across Title, Director, Genre, and Stars
    $searchTerm = "%{$query}%";
    $stmt = $pdo->prepare("
        SELECT * FROM movies 
        WHERE title LIKE ? 
           OR director LIKE ? 
           OR genre LIKE ? 
           OR star1 LIKE ? 
           OR star2 LIKE ?
        ORDER BY release_year DESC 
        LIMIT 48
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    $movies = $stmt->fetchAll();
} else {
    // Fallback: If no query provided, load recent movies
    $stmt = $pdo->query("SELECT * FROM movies ORDER BY release_year DESC LIMIT 18");
    $movies = $stmt->fetchAll();
}
?>

<div class="max-w-6xl mx-auto">
    <!-- Search Bar -->
    <div class="bg-brandCard p-6 rounded-xl border border-gray-800 mb-8 shadow-md">
        <form action="search.php" method="GET" class="flex gap-3">
            <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" 
                   placeholder="Search by title, director, genre, or actor..." 
                   class="flex-grow bg-gray-900 text-white text-sm px-4 py-3 rounded-lg border border-gray-700 focus:outline-none focus:border-brandGreen transition">
            <button type="submit" class="bg-brandGreen text-black font-bold text-xs px-6 py-3 rounded-lg hover:bg-green-400 transition uppercase tracking-wider">
                Search
            </button>
        </form>
    </div>

    <!-- Header Title -->
    <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-4">
        <?php if (!empty($query)): ?>
            <h1 class="text-2xl font-black">Search results for "<span class="text-brandGreen"><?= htmlspecialchars($query) ?></span>"</h1>
            <span class="text-xs text-brandText font-mono"><?= count($movies) ?> found</span>
        <?php else: ?>
            <h1 class="text-2xl font-black">Browse Films</h1>
            <span class="text-xs text-brandText font-mono">Latest catalog entries</span>
        <?php endif; ?>
    </div>

    <!-- Results Grid / Empty State -->
    <?php if (empty($movies) && !empty($query)): ?>
        <div class="bg-brandCard p-12 rounded-xl border border-gray-800 text-center">
            <p class="text-brandText text-base mb-2">No movies found matching "<span class="text-white font-semibold"><?= htmlspecialchars($query) ?></span>".</p>
            <p class="text-xs text-gray-500">Try searching for a different title, director name, or actor.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            <?php foreach ($movies as $movie): ?>
                <a href="movie.php?id=<?= $movie['id'] ?>" class="group block bg-brandCard rounded-xl overflow-hidden border border-gray-800 hover:border-brandGreen transition duration-200 shadow-md">
                    <div class="aspect-[2/3] overflow-hidden bg-gray-900">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="Poster" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-2.5">
                        <h3 class="font-bold text-xs truncate text-white group-hover:text-brandGreen transition"><?= htmlspecialchars($movie['title']) ?></h3>
                        <p class="text-[10px] text-brandText mt-0.5"><?= $movie['release_year'] ?> • <?= htmlspecialchars($movie['genre']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>