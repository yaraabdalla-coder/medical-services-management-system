
<?php

require_once __DIR__ . '/../../functions/db.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;}

$message = "";

// Get Cities
$cities = mysqli_query($conn, "SELECT * FROM cities");

// Get Services
$services = mysqli_query($conn, "SELECT * FROM services");


if (isset($_POST['submit'])) {

    $name = trim($_POST['order_name']);
    $mobile = trim($_POST['order_mobile']);
    $email = trim($_POST['order_email']);
    $service_id = (int) $_POST['order_serv_id'];
    $city_id = (int) $_POST['order_city_id'];
    $notes = trim($_POST['order_notes']);

    if (
        empty($name) ||
        empty($mobile) ||
        empty($email) ||
        $service_id <= 0 ||
        $city_id <= 0
    ) {

        $message = "Please Fill All Required Fields";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid Email Address";

    } else {

        $sql = "INSERT INTO orders
                (
                    order_name,
                    order_mobile,
                    order_email,
                    order_serv_id,
                    order_city_id,
                    order_notes
                )
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssiis",
            $name,
            $mobile,
            $email,
            $service_id,
            $city_id,
            $notes
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Order Added Successfully";

        } else {

            $message = "Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }

    // Refresh dropdown data
    $cities = mysqli_query($conn, "SELECT * FROM cities");
    $services = mysqli_query($conn, "SELECT * FROM services");
}

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Add New Order</h4>

        </div>

        <div class="card-body">

            <?php if ($message != ""): ?>

                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Customer Name</label>

                    <input type="text"
                           name="order_name"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Mobile</label>

                    <input type="text"
                           name="order_mobile"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="order_email"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Service</label>

                    <select name="order_serv_id"
                            class="form-select"
                            required>

                        <option value="">Choose Service</option>

                        <?php while ($service = mysqli_fetch_assoc($services)): ?>

                            <option value="<?= $service['id'] ?>">

                                <?= htmlspecialchars($service['name']) ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">City</label>

                    <select name="order_city_id"
                            class="form-select"
                            required>

                        <option value="">Choose City</option>

                        <?php while ($city = mysqli_fetch_assoc($cities)): ?>

                            <option value="<?= $city['id'] ?>">

                                <?= htmlspecialchars($city['name']) ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Notes</label>

                    <textarea name="order_notes"
                              class="form-control"></textarea>

                </div>

                <button type="submit"
                        name="submit"
                        class="btn btn-warning">

                    Add Order

                </button>

            </form>

        </div>

    </div>

</div>
