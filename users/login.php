<?php
require_once '../config/db.php';

// Form එක submit වුනොත්
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Database එකෙන් user එක සොයනවා
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Database එකේ තියෙන hashed password එක සහ user දුන්න password එක සංසන්දනය කරනවා
        if (password_verify($password, $user['password'])) {
            // මුරපදය හරි නම්, session එක පටන් ගෙන user info තියනවා
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // මුල් පිටුවට යවන්න
            header("Location: ../index.php");
            exit();
        } else {
            $error = "වැරදි පරිශීලක නාමයක් හෝ මුරපදයක්.";
        }
    } else {
        $error = "වැරදි පරිශීලක නාමයක් හෝ මුරපදයක්.";
    }
    $stmt->close();
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="container">
    <h2>ඇතුළු වන්න</h2>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">පරිශීලක නාමය</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">මුරපදය</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn">ඇතුළු වන්න</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>