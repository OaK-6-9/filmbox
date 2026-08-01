<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$person = trim($_GET['name'] ?? '');

if (empty($person)) {
    header("Location: index.php");
    exit;
}

// Fixed: Using positional placeholders (?) and passing 6 parameters to match the query slots
$stmt = $pdo->prepare("
    SELECT *, 
        CASE 
            WHEN director = ? THEN 'Director'
            ELSE 'Cast'
        END AS role_type
    FROM movies 
    WHERE director = ? 
       OR star1 = ? 
       OR star2 = ? 
       OR star3 = ? 
       OR star4 = ?
    ORDER BY release_year DESC
");
$stmt->execute([$person, $person, $person, $person, $person, $person]);
$movies = $stmt->fetchAll();
?>

<div class="max-w-5xl mx-auto">
    <!-- Person Profile Header -->
    <div class="bg-brandCard p-6 rounded-xl border border-gray-800 mb-8 shadow-md">
        <span class="text-xs uppercase font-bold text-brandGreen tracking-widest block mb-1">Filmography</span>
        <h1 class="text-3xl font-black text-white"><?= htmlspecialchars($person) ?></h1>
        <p class="text-xs text-brandText mt-1">
            Appears in <?= count($movies) ?> film<?= count($movies) === 1 ? '' : 's' ?> in catalog
        </p>
    </div>

    <!-- Filmography Grid -->
    <?php if (empty($movies)): ?>
        <div class="bg-brandCard p-8 rounded-xl border border-gray-800 text-center">
            <p class="text-brandText text-sm">No filmography found for "<?= htmlspecialchars($person) ?>".</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <?php foreach ($movies as $movie): ?>
                <a href="movie.php?id=<?= $movie['id'] ?>" class="group block bg-brandCard rounded-xl overflow-hidden border border-gray-800 hover:border-brandGreen transition duration-200 shadow-md">
                    <div class="aspect-[2/3] overflow-hidden bg-gray-900 relative">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="Poster" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-black/80 text-brandGreen border border-brandGreen/40">
                            <?= $movie['role_type'] ?>
                        </span>
                    </div>
                    <div class="p-3">
                        <h3 class="font-bold text-sm truncate text-white group-hover:text-brandGreen transition"><?= htmlspecialchars($movie['title']) ?></h3>
                        <div class="flex justify-between items-center text-xs text-brandText mt-1">
                            <span><?= $movie['release_year'] ?></span>
                            <span class="text-gray-500 text-[10px] truncate max-w-[90px]"><?= htmlspecialchars($movie['genre']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>    