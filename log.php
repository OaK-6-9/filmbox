<?php
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Block submission if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id     = $_SESSION['user_id']; // Logged in user ID
    $movie_id    = $_POST['movie_id'] ?? null;
    $rating      = $_POST['rating'] ?? 0;
    $liked       = isset($_POST['liked']) ? 1 : 0;
    $review_text = trim($_POST['review_text'] ?? '');
    $watched_date = date('Y-m-d H:i:s');

    if ($movie_id && $rating > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO reviews (user_id, movie_id, rating, liked, review_text, watched_date)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $movie_id, $rating, $liked, $review_text, $watched_date]);
    }

    header("Location: movie.php?id=" . $movie_id);
    exit;
}

header("Location: index.php");
exit;