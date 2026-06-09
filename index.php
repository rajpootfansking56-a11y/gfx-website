<?php
require_once 'config/db.php';

// Fetch all videos natively ordering by recent
$stmt = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
$videos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFX - Stream Premium Content</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo"><a href="index.php">GFX</a></div>
    <div class="search-container">
        <input type="text" id="searchVideos" placeholder="Search videos or genres...">
    </div>
    <div>
        <a href="admin/dashboard.php" class="admin-btn">Admin Panel</a>
    </div>
</header>

<main>
    <h2 class="grid-title">Trending Now</h2>
    <div class="video-grid">
        <?php if (count($videos) > 0): ?>
            <?php foreach ($videos as $video): ?>
                <div class="video-card" 
                     data-title="<?php echo htmlspecialchars(strtolower($video['title'])); ?>" 
                     data-desc="<?php echo htmlspecialchars(strtolower($video['description'])); ?>"
                     onclick="window.location.href='watch.php?id=<?php echo $video['id']; ?>'">
                    <div class="thumbnail-container">
                        <img src="<?php echo htmlspecialchars($video['thumbnail_path']); ?>" alt="Thumbnail">
                    </div>
                    <div class="video-info">
                        <h3><?php echo htmlspecialchars($video['title']); ?></h3>
                        <p><?php echo htmlspecialchars($video['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted);">No videos loaded yet.</p>
        <?php endif; ?>
    </div>
</main>

<script src="script.js"></script>
</body>
</html>