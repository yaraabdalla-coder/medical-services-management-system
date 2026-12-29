
<?php

require_once __DIR__ . '/../../functions/db.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] <= 0) {
    die("Invalid Service ID");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Service Not Found");
}

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4>Edit Service</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden" name="id"
                       value="<?= (int)$service['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Service Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($service['name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              required><?= htmlspecialchars($service['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           step="0.01"
                           min="0"
                           class="form-control"
                           value="<?= htmlspecialchars($service['price']) ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    Update Service
                </button>

                <a href="view.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>
