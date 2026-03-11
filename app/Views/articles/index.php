<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | Vizja University</title>
    <link rel="icon" type="png" href="https://cdn-icons-png.flaticon.com/512/2554/2554282.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>BLOG ARTICLES</h2>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <p>Hello, <?= htmlspecialchars($_SESSION['username']) ?>! <a href="index.php?action=logout" style="color: #e74c3c; font-weight: bold;">Logout</a></p>
        <a href="index.php?action=create" class="btn">Create an article</a>
    <?php else: ?>
        <p><a href="index.php?action=login">Login</a> to publish articles.</p>
    <?php endif; ?>
    
    <hr>
    
    <?php foreach($articles as $art): ?>
        <div class="article-card">
            <h3><?= htmlspecialchars($art['title']) ?> <small style="color: #7f8c8d; font-size: 0.7em;">(by <?= htmlspecialchars($art['username']) ?>)</small></h3>
            <p><?= nl2br(htmlspecialchars($art['content'])) ?></p>

            <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $art['user_id']): ?>
                
                <div class="article-actions">
                    <a href="index.php?action=edit&id=<?= $art['id'] ?>" class="btn btn-edit">Edit</a>
                    
                    <form action="index.php?action=delete" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="article_id" value="<?= $art['id'] ?>">
                        <button type="submit" class="btn btn-delete">Delete</button>
                    </form>
                </div>

            <?php endif; ?>
        </div>
    <?php endforeach; ?>

</body>
</html>