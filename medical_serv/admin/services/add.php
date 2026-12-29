
<?php

require_once __DIR__ . '/../../functions/db.php';

$message = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    if (empty($name) || empty($description) || $price === '') {

        $message = "Please Fill All Fields";

    } elseif (!is_numeric($price) || $price < 0) {

        $message = "Please Enter Valid Price";

    } else {

        $sql = "INSERT INTO services (name, description, price)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssd",
            $name,
            $description,
            $price
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Service Added Successfully";

        } else {

            $message = "Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }
}

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>Add New Service</h4>

        </div>

        <div class="card-body">

            <?php if ($message != ""): ?>

                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Service Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              required></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           min="0"
                           step="0.01"
                           required>

                </div>

                <button type="submit"
                        name="submit"
                        class="btn btn-success">

                    Add Service

                </button>

            </form>

        </div>

    </div>

</div>
