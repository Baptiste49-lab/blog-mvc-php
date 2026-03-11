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

    <form action="index.php?action=edit&id=<?= $article['id'] ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <h2>EDIT ARTICLE</h2>
        
        <input type="text" name="title" value="<?= htmlspecialchars($article['title']) ?>" required>
        
        <textarea name="content" rows="8" required><?= htmlspecialchars($article['content']) ?></textarea>
        
        <button type="submit" class="btn" style="background: #f39c12;">Update article</button>
    </form>

    <br>
    <div style="text-align: center;">
        <a href="index.php?action=home" style="color: #7f8c8d; text-decoration: none; font-weight: bold;">&larr; Back to home</a>
    </div>

</body>
</html>