<?php
// 1. MUST BE REPLACED WITH YOUR ACTUAL KEY FROM https://www.themoviedb.org/settings/api
define('TMDB_API_KEY', 'd0eb3cbb06c1d65abd70f0ab293efaef'); 

define('TMDB_IMAGE_BASE', 'https://image.tmdb.org/t/p/w500');
define('TMDB_BACKDROP_BASE', 'https://image.tmdb.org/t/p/w1280');

/**
 * Fetch data from TMDB API endpoint with error reporting
 */
function fetchTMDB($endpoint, $params = []) {
    if (TMDB_API_KEY === 'YOUR_TMDB_API_KEY_HERE' || empty(TMDB_API_KEY)) {
        return [];
    }

    $params['api_key'] = TMDB_API_KEY;
    $url = "https://api.themoviedb.org/3" . $endpoint . "?" . http_build_query($params);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    // Crucial: Set User-Agent so Cloudflare doesn't block local cURL calls
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true) ?? [];
}

/**
 * Gets a movie from local DB, or fetches from TMDB and caches it locally
 */
function getOrCacheMovie($pdo, $tmdb_id) {
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE tmdb_id = ?");
    $stmt->execute([$tmdb_id]);
    $movie = $stmt->fetch();

    if ($movie) {
        return $movie;
    }

    $tmdb_movie = fetchTMDB("/movie/{$tmdb_id}");
    if (!$tmdb_movie || isset($tmdb_movie['status_code'])) {
        return null;
    }

    $title = $tmdb_movie['title'];
    $release_year = !empty($tmdb_movie['release_date']) ? substr($tmdb_movie['release_date'], 0, 4) : null;
    $poster_path = $tmdb_movie['poster_path'] ?? null;
    $backdrop_path = $tmdb_movie['backdrop_path'] ?? null;
    $overview = $tmdb_movie['overview'] ?? '';

    $insert = $pdo->prepare("
        INSERT INTO movies (tmdb_id, title, release_year, poster_path, backdrop_path, overview)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insert->execute([$tmdb_id, $title, $release_year, $poster_path, $backdrop_path, $overview]);

    $stmt->execute([$tmdb_id]);
    return $stmt->fetch();
}