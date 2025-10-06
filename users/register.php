<?php
require_once '../config/db.php';

// Form එක submit වුනොත් මේ කොටස වැඩ කරනවා
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // මූලික validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = "සියලුම ක්ෂේත්‍ර පුරවන්න.";
    } elseif ($password !== $password_confirm) {
        $error = "මුරපද දෙක සමාන නොවේ.";
    } else {
        // Password එක ආරක්ෂිතව හැදිලා තියන්න (hashing)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Database එකට user එක add කරන්න
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            // හැකරියාත්මක වුනොත් login පිටුවට යවන්න
            header("Location: login.php");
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
    <h2>නව ගිණුමක් තනන්න</h2>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="form-group">
            <label for="username">පරිශීලක නාමය</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="email">විද්‍යුත් තැපෑල</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">මුරපදය</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">මුරපදය තහවුරු කරන්න</label>
            <input type="password" name="password_confirm" id="password_confirm" required>
        </div>
        <button type="submit" class="btn">ලියාපදිංචි වන්න</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>