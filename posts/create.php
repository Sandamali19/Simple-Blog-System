<?php
require_once '../config/db.php';

// User කෙනෙක් ලොග් වෙලා නැත්නම් login පිටුවට යවන්න
if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

// Form එක submit වුනොත්
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        $error = "මාතෘකාව සහ අන්තර්ගතය පුරවන්න.";
    } else {
        // Database එකට නව ලිපිය add කරන්න
        $sql = "INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $user_id, $title, $content);

        if ($stmt->execute()) {
            // හැකරියාත්මක වුනොත් මුල් පිටුවට යවන්න
            header("Location: ../index.php");
            exit();
        } else {
            $error = "දෝෂයක් සිදු විය. කරුණාකර නැවත උත්සාහ කරන්න.";
        }
        $stmt->close();
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="container">
    <h2>නව ලිපියක් ලියන්න</h2>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="create.php" method="POST">
        <div class="form-group">
            <label for="title">මාතෘකාව</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div class="form-group">
            <label for="content">අන්තර්ගතය</label>
            <textarea name="content" id="content" rows="10" required></textarea>
        </div>
        <button type="submit" class="btn">ලිපිය පළ කරන්න</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>