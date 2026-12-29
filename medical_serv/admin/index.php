<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/../../config.php';
 require_once __DIR__ . '/inc/header.php';

$message = "";
$message_type = "";

// Get Services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");

// Get Cities
$cities = mysqli_query($conn, "SELECT * FROM cities ORDER BY id DESC");

// Booking
if (isset($_POST['book'])) {

    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $service = (int) $_POST['service'];
    $city = (int) $_POST['city'];
    $notes = trim($_POST['notes']);

    if (
        empty($name) ||
        empty($mobile) ||
        empty($email) ||
        $service <= 0 ||
        $city <= 0
    ) {
        $message = "Please fill all required fields";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid Email";
        $message_type = "danger";

    } else {

        $sql = "INSERT INTO orders
        (
            order_name,
            order_mobile,
            order_email,
            order_serv_id,
            order_city_id,
            order_notes,
            order_created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssiis",
            $name,
            $mobile,
            $email,
            $service,
            $city,
            $notes
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Your Booking Has Been Added Successfully!";
            $message_type = "success";
        } else {
            $message = "Something Went Wrong";
            $message_type = "danger";
        }
    }
}
?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white text-center py-3">
                    <h3>Medical System</h3>
                    <p class="mb-0">Book Your Medical Service</p>
                </div>

                <div class="card-body p-4">

                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?= $message_type ?>">
                            <?= htmlspecialchars($message) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Enter Your Name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control"
                                   placeholder="Enter Your Mobile" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="Enter Your Email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Service</label>
                            <select name="service" class="form-select" required>
                                <option value="">Choose Service</option>

                                <?php while ($row = mysqli_fetch_assoc($services)): ?>
                                    <option value="<?= $row['id'] ?>">
                                        <?= htmlspecialchars($row['name']) ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select City</label>
                            <select name="city" class="form-select" required>
                                <option value="">Choose City</option>

                                <?php while ($row = mysqli_fetch_assoc($cities)): ?>
                                    <option value="<?= $row['id'] ?>">
                                        <?= htmlspecialchars($row['name']) ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control"
                                      rows="4" placeholder="Write Your Notes"></textarea>
                        </div>

                        <button type="submit" name="book" class="btn btn-primary w-100">
                            Confirm Booking
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>