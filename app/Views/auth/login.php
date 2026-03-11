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

    <form action="index.php?action=login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <h2>LOGIN</h2>
        
        <?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>
        
        <input type="text" name="username" placeholder="Username..." required>
        <input type="password" name="password" placeholder="Password..." required>
        
        <button type="submit" class="btn">Login</button>
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="index.php?action=register" style="color: #3498db; text-decoration: none; font-weight: bold;">Create an account</a>
        </p>
    </form>

    <br>
    <div style="text-align: center;">
        <a href="index.php?action=home" style="color: #7f8c8d; text-decoration: none; font-weight: bold;">&larr; Back to home</a>
    </div>

</body>
</html>