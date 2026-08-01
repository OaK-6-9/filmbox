<?php
require_once 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = trim($_POST['title']);
    $release_year = (int)$_POST['release_year'];
    $director     = trim($_POST['director']);
    $genre        = trim($_POST['genre']);
    $poster_url   = trim($_POST['poster_url']);
    $overview     = trim($_POST['overview']);

    if (!empty($title) && !empty($release_year)) {
        $stmt = $pdo->prepare("
            INSERT INTO movies (title, release_year, director, genre, poster_url, overview)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $release_year, $director, $genre, $poster_url, $overview]);
        
        $new_id = $pdo->lastInsertId();
        header("Location: movie.php?id=" . $new_id);
        exit;
    } else {
        $message = "Title and Release Year are required.";
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-xl mx-auto bg-brandCard p-6 rounded-lg border border-gray-800">
    <h1 class="text-2xl font-bold mb-6 text-brandGreen">Add Movie to Database</h1>

    <?php if ($message): ?>
        <p class="text-red-400 text-sm mb-4"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="add_movie.php" class="space-y-4">
        <div>
            <label class="block text-xs text-brandText mb-1">Movie Title *</label>
            <input type="text" name="title" required class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-brandText mb-1">Release Year *</label>
                <input type="number" name="release_year" value="2024" required class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-brandText mb-1">Director</label>
                <input type="text" name="director" class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs text-brandText mb-1">Genre</label>
            <input type="text" name="genre" placeholder="Sci-Fi, Drama..." class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white">
        </div>

        <div>
            <label class="block text-xs text-brandText mb-1">Poster Image URL</label>
            <input type="url" name="poster_url" placeholder="https://example.com/poster.jpg" class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white">
        </div>

        <div>
            <label class="block text-xs text-brandText mb-1">Overview / Synopsis</label>
            <textarea name="overview" rows="3" class="w-full bg-gray-800 border border-gray-700 p-2 rounded text-sm text-white"></textarea>
        </div>

        <button type="submit" class="w-full bg-brandGreen text-black font-bold py-2 rounded text-sm hover:bg-green-400 transition">Save Movie</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>