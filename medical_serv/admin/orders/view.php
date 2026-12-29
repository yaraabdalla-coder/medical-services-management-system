
<?php

require_once __DIR__ . '/../../functions/db.php';


$sql = "
    SELECT
        orders.*,
        services.name AS service_name,
        cities.name AS city_name

    FROM orders

    LEFT JOIN services
        ON orders.order_serv_id = services.id

    LEFT JOIN cities
        ON orders.order_city_id = cities.id

    ORDER BY orders.order_id DESC
";

$result = mysqli_query($conn, $sql);

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning
                    d-flex justify-content-between">

            <h4>All Orders</h4>

            <a href="add.php" class="btn btn-light">
                Add New Order
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-warning">

                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>City</th>
                            <th>Notes</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($result && mysqli_num_rows($result) > 0): ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($row['order_id']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['order_name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['order_mobile']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['order_email']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['service_name'] ?? 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['city_name'] ?? 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['order_notes'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['order_created_at'] ?? '') ?>
                                    </td>

                                    <td>

                                        <a href="edit.php?id=<?= (int)$row['order_id'] ?>"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="delete.php"
                                              method="POST"
                                              class="d-inline">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$row['order_id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this order?')">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center">
                                    No Orders Found
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
