<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$movie_id = $_GET['id'] ?? null;
if (!$movie_id) {
    header("Location: index.php");
    exit;
}

// Fetch Movie Details
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();

if (!$movie) {
    die("<div class='text-center py-12 text-brandText'>Movie not found in local database.</div>");
}

// Fetch Reviews
$stmt = $pdo->prepare("
    SELECT r.*, u.username 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.movie_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$movie_id]);
$reviews = $stmt->fetchAll();
?>

<div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        
        <!-- Left Column: Poster & Log Form -->
        <div class="md:col-span-1">
            <div class="rounded-xl overflow-hidden shadow-2xl border border-gray-800 bg-brandCard mb-6 group">
                <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="Poster" 
                     class="w-full h-auto object-cover group-hover:scale-105 transition duration-300">
            </div>

            <!-- Review / Rating Form -->
            <div class="bg-brandCard p-5 rounded-xl border border-gray-800 shadow-lg">
                <h3 class="text-xs font-bold uppercase tracking-widest text-brandGreen mb-4 flex items-center justify-between">
                    <span>Log Film</span>
                    <span class="text-gray-500 font-normal">Today</span>
                </h3>

                <form action="log.php" method="POST" class="space-y-4">
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">

                    <!-- Star Rating Input -->
                    <div>
                        <label class="block text-xs font-semibold text-brandText mb-2">Rating</label>
                        <input type="hidden" name="rating" id="rating-val" value="0">
                        
                        <div class="flex items-center gap-1" id="star-container">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <button type="button" data-star="<?= $i ?>" class="star-btn text-2xl text-gray-600 hover:text-brandGreen transition-colors focus:outline-none">★</button>
                            <?php endfor; ?>
                            <span id="rating-text" class="text-xs text-brandText font-mono ml-2">0.0</span>
                        </div>
                    </div>

                    <!-- Like Toggle Button -->
                    <div class="pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none bg-gray-800/60 p-2.5 rounded-lg border border-gray-700 hover:border-gray-600 transition">
                            <input type="checkbox" name="liked" id="liked" class="hidden peer">
                            <span class="text-lg grayscale peer-checked:grayscale-0 peer-checked:scale-125 transition-transform">❤️</span>
                            <span class="text-xs text-brandText peer-checked:text-white font-medium">Like this film</span>
                        </label>
                    </div>

                    <!-- Review Text area -->
                    <div>
                        <label class="block text-xs font-semibold text-brandText mb-1.5">Review</label>
                        <textarea name="review_text" rows="3" placeholder="Add a review..." 
                                  class="w-full bg-gray-900 border border-gray-700 text-xs text-white rounded-lg p-2.5 focus:outline-none focus:border-brandGreen transition"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-brandGreen text-black font-bold text-xs py-2.5 rounded-lg hover:bg-green-400 transition shadow-lg shadow-green-900/20">
                        SAVE LOG
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Movie Info & Review Feed -->
        <div class="md:col-span-3">
            <div class="bg-brandCard p-6 rounded-xl border border-gray-800 mb-8 shadow-md">
                <h1 class="text-4xl font-black tracking-tight flex items-baseline gap-3">
                    <?= htmlspecialchars($movie['title']) ?> 
                    <span class="text-2xl font-normal text-brandText"><?= $movie['release_year'] ?></span>
                </h1>
                
                <!-- Clickable Director & Genre -->
                <div class="flex items-center gap-3 text-xs text-brandGreen font-medium mt-2">
                    <span>Directed by 
                        <a href="person.php?name=<?= urlencode($movie['director']) ?>" class="hover:text-white underline underline-offset-4 decoration-brandGreen transition">
                            <?= htmlspecialchars($movie['director']) ?>
                        </a>
                    </span>
                    <span>•</span>
                    <span class="text-gray-400"><?= htmlspecialchars($movie['genre']) ?></span>
                </div>

                <!-- Clickable Main Cast Badges -->
                <?php 
                $cast = array_filter([$movie['star1'] ?? null, $movie['star2'] ?? null, $movie['star3'] ?? null, $movie['star4'] ?? null]);
                if (!empty($cast)): 
                ?>
                    <div class="mt-4 pt-3 border-t border-gray-800/80 flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-bold uppercase tracking-wider text-brandText">Starring:</span>
                        <?php foreach ($cast as $actor): ?>
                            <a href="person.php?name=<?= urlencode($actor) ?>" 
                               class="text-xs bg-gray-900/80 hover:bg-brandGreen hover:text-black border border-gray-700 text-gray-200 px-2.5 py-1 rounded-full font-medium transition">
                                <?= htmlspecialchars($actor) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <p class="text-sm text-gray-300 leading-relaxed mt-4"><?= htmlspecialchars($movie['overview']) ?></p>
            </div>

            <h2 class="text-lg font-bold mb-4 flex items-center justify-between border-b border-gray-800 pb-2">
                <span>Community Reviews</span>
                <span class="text-xs text-brandText font-normal"><?= count($reviews) ?> logs</span>
            </h2>

            <?php if (empty($reviews)): ?>
                <div class="bg-brandCard/50 p-6 rounded-xl border border-gray-800/80 text-center">
                    <p class="text-brandText text-sm italic">No reviews logged yet. Be the first to rate this movie!</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
    <?php foreach ($reviews as $rev): ?>
        <div class="bg-brandCard p-4 rounded-xl border border-gray-800 shadow-sm">
            <div class="flex justify-between items-center mb-2">
                <!-- User name linking to their public profile -->
                <a href="profile.php?user=<?= urlencode($rev['username']) ?>" class="font-bold text-sm text-white hover:text-brandGreen transition">
                    @<?= htmlspecialchars($rev['username']) ?>
                </a>
                
                <div class="flex items-center gap-3">
                    <span class="text-xs text-brandText"><?= date('M j, Y', strtotime($rev['watched_date'])) ?></span>
                    
                    <!-- Only show Delete button if the review belongs to the logged-in user -->
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $rev['user_id']): ?>
                        <form action="delete_log.php" method="POST" onsubmit="return confirm('Delete your log for this movie?');">
                            <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                            <button type="submit" class="text-xs text-red-500 hover:text-red-400 transition">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="flex items-center gap-2 mb-2">
                <?= renderStars($rev['rating']) ?>
                <?php if ($rev['liked']): ?><span class="text-sm">❤️</span><?php endif; ?>
            </div>

            <?php if (!empty($rev['review_text'])): ?>
                <p class="text-sm text-gray-200 mt-2 bg-gray-900/60 p-3 rounded-lg border border-gray-800/80 leading-relaxed">
                    "<?= htmlspecialchars($rev['review_text']) ?>"
                </p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Interactive Star Rating Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('rating-val');
    const ratingText = document.getElementById('rating-text');

    let currentRating = 0;

    stars.forEach((star, index) => {
        star.addEventListener('click', () => {
            currentRating = index + 1;
            ratingInput.value = currentRating;
            ratingText.textContent = currentRating.toFixed(1) + ' / 5.0';
            highlightStars(currentRating);
        });

        star.addEventListener('mouseenter', () => {
            highlightStars(index + 1);
        });
    });

    document.getElementById('star-container').addEventListener('mouseleave', () => {
        highlightStars(currentRating);
    });

    function highlightStars(count) {
        stars.forEach((s, idx) => {
            if (idx < count) {
                s.classList.remove('text-gray-600');
                s.classList.add('text-brandGreen');
            } else {
                s.classList.remove('text-brandGreen');
                s.classList.add('text-gray-600');
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>