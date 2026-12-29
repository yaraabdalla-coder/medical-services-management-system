
<?php

require_once __DIR__ . '/../../functions/db.php';



if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] <= 0) {
    die("Invalid City ID");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM cities WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$city = mysqli_fetch_assoc($result);

if (!$city) {
    die("City Not Found");
}

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Edit City</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden" name="id"
                       value="<?= (int)$city['id'] ?>">

                <div class="mb-3">

                    <label class="form-label">City Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($city['name']) ?>"
                           required>

                </div>

                <button type="submit" class="btn btn-primary">
                    Update City
                </button>

                <a href="view.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>
