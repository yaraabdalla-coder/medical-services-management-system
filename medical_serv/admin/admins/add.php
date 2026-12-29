<?php




require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../functions/messages.php';
require_once __DIR__ . '/../../functions/validate.php';
require_once __DIR__ . '/../../functions/db.php';






$error_message = "";
$success_message = "";

$name = "";
$email = "";

if (isset($_POST['add']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check Empty Fields
    if (checkEmpty($name) || checkEmpty($email) || checkEmpty($password))
    {
        $error_message = "Please Fill All Fields";
    }

    // Check Email
    else if (!validEmail($email))
    {
        $error_message = "Please Correct Email";
    }

    else
    {
        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert Admin
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO admins (admin_name, admin_email, admin_password, admin_type)
             VALUES (?, ?, ?, 'admin')"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);
        }

        if ($stmt && mysqli_stmt_execute($stmt)) {
            $success_message = "Admin Added Successfully";

            $name = "";
            $email = "";
        }
        else
        {
            $error_message = "Error Adding Admin";
        }

        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
    }
}

require_once __DIR__ . '/../inc/header.php';

?>

<div class="container mt-5">

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Admin</h4>
        </div>

        <div class="card-body">

            <!-- Error Message -->
            <?php showErrorMessage($error_message); ?>

            <!-- Success Message -->
            <?php showSuccessMessage($success_message); ?>

            <form action="" method="POST">

                <!-- Name -->
                <div class="mb-3">

                    <label class="form-label">Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter Name"
                        value="<?= htmlspecialchars($name) ?>"
                    >

                </div>

                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="text"
                        name="email"
                        class="form-control"
                        placeholder="Enter Email"
                        value="<?= htmlspecialchars($email) ?>"
                    >

                </div>

                <!-- Password -->
                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter Password"
                    >

                </div>

                <!-- Buttons -->
                <button
                    type="submit"
                    name="add"
                    class="btn btn-primary"
                >
                    Add Admin
                </button>

                <a href="view.php" class="btn btn-secondary">
                    View All Admins
                </a>

            </form>

        </div>
    </div>

</div>

<?php

require_once __DIR__ . '/../inc/footer.php';

?>
