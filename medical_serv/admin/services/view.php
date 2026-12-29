
<?php

require_once __DIR__ . '/../../functions/db.php';

$sql = "SELECT * FROM services ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white
                    d-flex justify-content-between">

            <h4>All Services</h4>

            <a href="add.php" class="btn btn-light">
                Add New Service
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-success">

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <td><?= htmlspecialchars($row['id']) ?></td>

                                <td><?= htmlspecialchars($row['name']) ?></td>

                                <td><?= htmlspecialchars($row['description']) ?></td>

                                <td><?= htmlspecialchars($row['price']) ?></td>

                                <td><?= htmlspecialchars($row['created_at'] ?? '') ?></td>

                                <td>

                                    <!-- Edit Button -->
                                    <a href="edit.php?id=<?= $row['id'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="delete.php"
                                          method="POST"
                                          class="d-inline">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= $row['id'] ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this service?')">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center">
                                No Services Found
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>