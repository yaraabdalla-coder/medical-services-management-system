
<?php

require_once __DIR__ . '/../../functions/db.php';




$sql = "SELECT * FROM cities ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white
                    d-flex justify-content-between">

            <h4>All Cities</h4>

            <a href="add.php" class="btn btn-light">
                Add New City
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>City Name</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row['id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['created_at'] ?? '') ?>
                                </td>

                                <td>

                                    <a href="edit.php?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          class="d-inline">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int)$row['id'] ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this city?')">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                No Cities Found
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
