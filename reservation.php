<?php
require "includes/db.php";
require "includes/menus.php";

$errors = [];
$name = $email = $phone = $notes = "";
$guests = 2;
// If we came from a "Reserve this dinner" button, ?dinner=3 pre-selects that dinner.
$dinnerId = isset($_GET["dinner"]) ? (int)$_GET["dinner"] : 0;

// This block only runs when the form has been submitted (POST).
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Read the form values. "?? ''" means: use an empty text if the field is missing.
    $name     = trim($_POST["full_name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $notes    = trim($_POST["notes"] ?? "");
    $guests   = (int)($_POST["guests"] ?? 0);
    $dinnerId = (int)($_POST["dinner"] ?? 0);

    // 2. Validate on the server. (JavaScript checks too, but it can be bypassed, so PHP must check.)
    if ($name === "") {
        $errors[] = "Please enter your full name.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match("/^[0-9+ ]{7,15}$/", $phone)) {
        $errors[] = "Phone must be 7 to 15 characters: digits, spaces or +.";
    }
    if (!isset($menus[$dinnerId])) {
        $errors[] = "Please choose a dinner.";
    }
    if ($guests < 1 || $guests > 8) {
        $errors[] = "Guests must be between 1 and 8.";
    }

    // 3. If everything is valid, save it. The ? marks are placeholders (prepared statement),
    //    which stops SQL injection.
    if (empty($errors)) {
        $dinnerText = $menus[$dinnerId]["title"] . " - " . $menus[$dinnerId]["date"];

        $stmt = $conn->prepare("INSERT INTO reservations (full_name, email, phone, dinner, guests, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $name, $email, $phone, $dinnerText, $guests, $notes);
        $stmt->execute();
        $stmt->close();

        // Redirect so refreshing the page does not send the form twice.
        header("Location: reservation.php?sent=1");
        exit;
    }
}

$pageTitle  = "Reserve";
$activePage = "reserve";
$base       = "";
require "includes/header.php";
?>

<main class="container my-5">
    <h1>Reserve a seat</h1>

    <?php if (isset($_GET["sent"])) { ?>
        <div class="alert alert-success" role="alert">Thank you! Your reservation is in.</div>
    <?php } ?>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $error) { ?>
                    <li><?= e($error) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <!-- novalidate turns off the browser's own messages so our JavaScript messages show instead -->
    <form id="reservation-form" method="post" action="reservation.php" novalidate>

        <div class="mb-3">
            <label for="full_name" class="form-label">Full name</label>
            <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e($name) ?>">
            <div class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>">
            <div class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?= e($phone) ?>">
            <div class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
            <label for="dinner" class="form-label">Dinner</label>
            <select class="form-select" id="dinner" name="dinner">
                <option value="">Choose a dinner...</option>
                <?php foreach ($menus as $id => $menu) { ?>
                    <option value="<?= $id ?>" data-price="<?= $menu['price'] ?>" <?= ($id == $dinnerId) ? "selected" : "" ?>>
                        <?= e($menu["title"]) ?> (<?= e($menu["date"]) ?>)
                    </option>
                <?php } ?>
            </select>
            <div class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
            <label for="guests" class="form-label">Number of guests (1 to 8)</label>
            <input type="number" class="form-control" id="guests" name="guests" min="1" max="8" value="<?= e($guests) ?>">
            <div class="invalid-feedback"></div>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Allergies or notes (optional)</label>
            <textarea class="form-control" id="notes" name="notes" rows="3"><?= e($notes) ?></textarea>
        </div>

        <p>Estimated total: <strong id="total">0</strong> EGP</p>

        <button type="submit" class="btn btn-warning btn-lg">Reserve seats</button>
    </form>
</main>

<?php require "includes/footer.php"; ?>
