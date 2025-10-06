<?php
// Session එක පටන් ගන්න. මේක තියෙන්න ඕනෑ user තොරතුරු පාවිච්චි කරන හැම පිටුවකම.
session_start();
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>මගේ බ්ලොග් අඩවිය</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="nav-brand">මගේ බ්ලොග්</a>
            <ul class="nav-links">
                <li><a href="index.php">මුල් පිටුව</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- User කෙනෙක් ලොග් වෙලා ඉච්චොත් මේ පෙන්නන්න -->
                    <li><a href="posts/create.php">ලිපියක් ලියන්න</a></li>
                    <li><a href="logout.php">පිටවෙන්න (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <!-- User කෙනෙක් ලොග් වෙලා නැත්නම් මේ පෙන්නන්න -->
                    <li><a href="users/login.php">ඇතුළු වන්න</a></li>
                    <li><a href="users/register.php">ලියාපදිංචි වන්න</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">