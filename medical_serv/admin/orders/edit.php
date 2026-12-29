
<?php

require_once __DIR__ . '/../../functions/db.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;}


if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] <= 0) {
    die("Invalid Order ID");
}

$id = (int) $_GET['id'];

// Get order
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order Not Found");
}

// Get cities
$cities = mysqli_query($conn, "SELECT * FROM cities ORDER BY name ASC");

// Get services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY name ASC");

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4>Edit Order</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden" name="id"
                       value="<?= (int)$order['order_id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($order['order_name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile</label>

                    <input type="text"
                           name="mobile"
                           class="form-control"
                           value="<?= htmlspecialchars($order['order_mobile']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($order['order_email']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Service</label>

                    <select name="service_id" class="form-select" required>

                        <?php while ($service = mysqli_fetch_assoc($services)): ?>

                            <option value="<?= (int)$service['id'] ?>"
                                <?= $service['id'] == $order['order_serv_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($service['name']) ?>

                            </option>

                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">City</label>

                    <select name="city_id" class="form-select" required>

                        <?php while ($city = mysqli_fetch_assoc($cities)): ?>

                            <option value="<?= (int)$city['id'] ?>"
                                <?= $city['id'] == $order['order_city_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($city['name']) ?>

                            </option>

                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>

                    <textarea name="notes"
                              class="form-control"><?= htmlspecialchars($order['order_notes'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update Order
                </button>

                <a href="view.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>
