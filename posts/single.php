<?php
require_once '../config/db.php';

// URL එකෙන් ලිපියේ ID එක අරගන්න
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

 $post_id = $_GET['id'];

// Database එකෙන් විශේෂිත ලිපිය සොයනවා
 $sql = "SELECT posts.title, posts.content, posts.created_at, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        WHERE posts.id = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $post_id);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows !== 1) {
    // එවැනි ලිපියක් නැත්නම් මුල් පිටුවට යවන්න
    header("Location: ../index.php");
    exit();
}

 $post = $result->fetch_assoc();
?>

<?php require_once '../includes/header.php'; ?>

<div class="container">
    <article class="post">
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
            <?php echo htmlspecialchars($post['username']); ?> විසින් | <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?>
        </div>
        <div class="post-content">
            <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
        </div>
    </article>
    <a href="../index.php" class="btn">← ආපසු ලිපි ලැයිස්තුවට</a>
</div>

<?php require_once '../includes/footer.php'; ?>