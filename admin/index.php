<?php
require "../includes/db.php";
require_admin();

// Handle the buttons in the table (Update and Delete). Each button sends a POST form.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = (int)$_POST["id"];
    $action = $_POST["action"];

    if ($action === "confirm" || $action === "cancel") {
        // UPDATE: change the status
        $status = ($action === "confirm") ? "confirmed" : "cancelled";
        $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    } elseif ($action === "delete") {
        // DELETE: remove the reservation
        $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: index.php"); // reload the page so the table shows the change
    exit;
}

// READ: get all reservations, newest first
$result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");

// Bootstrap colour name for each status
$badge = ["pending" => "warning", "confirmed" => "success", "cancelled" => "secondary"];

$pageTitle  = "Admin";
$activePage = "admin";
$base       = "../";
require "../includes/header.php";
?>

<main class="container my-5">
    <h1>Reservations</h1>
    <p><?= $result->num_rows ?> reservation(s) in total.</p>

    <div class="table-responsive">
        <table id="reservations-table" class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Dinner</th>
                    <th>Guests</th>
                    <th>Notes</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= e($row["full_name"]) ?></td>
                        <td><?= e($row["email"]) ?><br><?= e($row["phone"]) ?></td>
                        <td><?= e($row["dinner"]) ?></td>
                        <td><?= $row["guests"] ?></td>
                        <td><?= e($row["notes"]) ?></td>
                        <td><span class="badge text-bg-<?= $badge[$row['status']] ?>"><?= e($row["status"]) ?></span></td>
                        <td>
                            <form method="post" action="index.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="action" value="confirm">
                                <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                            </form>
                            <form method="post" action="index.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit" class="btn btn-sm btn-secondary">Cancel</button>
                            </form>
                            <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('Delete this reservation?');">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<?php require "../includes/footer.php"; ?>
