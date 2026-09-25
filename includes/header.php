<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function renderStars($rating) {
    if (!$rating || $rating <= 0) return '';
    $full = floor($rating);
    $stars = str_repeat('★', $full);
    return '<span class="text-brandGreen text-sm font-bold tracking-wider">' . $stars . '</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilmBox</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBg: '#14181c',
                        brandCard: '#1f252c',
                        brandGreen: '#00e054',
                        brandText: '#9ab'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brandBg text-white min-h-screen flex flex-col font-sans">
    
    <!-- Navigation Bar -->
    <nav class="border-b border-gray-800 bg-brandBg/90 backdrop-blur sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="index.php" class="text-2xl font-black tracking-wider text-white flex items-center gap-1">
                    FILM<span class="text-brandGreen">BOX</span>
                </a>
                <div class="hidden md:flex items-center gap-6 text-xs font-bold uppercase tracking-widest text-brandText">
    <a href="index.php" class="hover:text-white transition">Activity</a>
    <a href="movies.php" class="hover:text-white transition">Films</a>
    <a href="search.php" class="hover:text-white transition">Search</a>
    
    <!-- Admin-only Add Movie UI Option -->
    <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
        <a href="add_movie.php" class="text-brandGreen hover:text-white transition">+ Add Film</a>
    <?php endif; ?>
</div>
            </div>

            <!-- User Auth Links -->
            <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-wider">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="text-brandGreen hover:underline flex items-center gap-1">
                        👤 @<?= htmlspecialchars($_SESSION['username']) ?>
                    </a>
                    <a href="logout.php" class="bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded transition">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-brandText hover:text-white transition">Log In</a>
                    <a href="register.php" class="bg-brandGreen text-black px-3.5 py-1.5 rounded font-black hover:bg-green-400 transition">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8"></main>