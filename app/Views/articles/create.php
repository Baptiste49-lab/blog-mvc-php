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

    <form action="index.php?action=create" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <h2>NEW ARTICLE</h2>
        
        <input type="text" name="title" placeholder="Title..." required>
        <textarea name="content" placeholder="Content..." rows="8" required></textarea>
        
        <button type="submit" class="btn">Publish</button>
    </form>

    <br>
    <div style="text-align: center;">
        <a href="index.php?action=home" style="color: #3498db; text-decoration: none; font-weight: bold;">&larr; Back to home</a>
    </div>

</body>
</html>