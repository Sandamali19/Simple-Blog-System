
<?php
require_once 'config/db.php';

// Database එකෙන් සියලුම ලිපි අරගෙන, ඒවාට අදාළ user නාමයත් එකතු කරගන්න (JOIN)
 $sql = "SELECT posts.id, posts.title, posts.content, posts.created_at, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";
 $result = $conn->query($sql);
?>

<?php require_once 'includes/header.php'; ?>

<div class="container">
    <h1>මගේ බ්ලොග් අඩවියේ ලිපි</h1>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <article class="post">
                <h2><a href="posts/single.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h2>
                <div class="post-meta">
                    <?php echo htmlspecialchars($row['username']); ?> විසින් | <?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?>
                </div>
                <p>
                    <?php 
                        // Content එකේ මුල් අක්ෂර 200 ක් පමණ පෙන්නනවා
                        echo substr(htmlspecialchars($row['content']), 0, 200) . '...'; 
                    ?>
                </p>
                <a href="posts/single.php?id=<?php echo $row['id']; ?>" class="btn">වැඩිදුර කියවන්න</a>
            </article>
        <?php endwhile; ?>
    <?php else: ?>
        <p>තවම ලිපි පළ වී නැත.</p>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>