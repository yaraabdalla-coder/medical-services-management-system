
<?php

require_once __DIR__ . '/../../functions/db.php';





$message = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);

    if (empty($name)) {

        $message = "Please enter city name";

    } else {

        $sql = "INSERT INTO cities (name) VALUES (?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $name);

        if (mysqli_stmt_execute($stmt)) {

            $message = "City Added Successfully";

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

        <div class="card-header bg-primary text-white">
            <h4>Add New City</h4>
        </div>

        <div class="card-body">

            <?php if ($message != ""): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">City Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter City Name"
                        required
                    >

                </div>

                <button type="submit" name="submit"
                        class="btn btn-primary">

                    Add City

                </button>

            </form>

        </div>

    </div>

</div>
