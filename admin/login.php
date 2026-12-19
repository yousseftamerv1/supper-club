<?php
require "../includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Find the admin by username (prepared statement)
    $stmt = $conn->prepare("SELECT password_hash FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // password_verify compares the typed password with the stored hash
    if ($row && password_verify($password, $row["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["admin_logged_in"] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}

$pageTitle  = "Admin login";
$activePage = "admin";
$base       = "../";
require "../includes/header.php";
?>

<main class="container my-5">
    <h1>Admin login</h1>

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php } ?>

    <form id="login-form" method="post" action="login.php">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-dark">Log in</button>
    </form>
</main>

<?php require "../includes/footer.php"; ?>
