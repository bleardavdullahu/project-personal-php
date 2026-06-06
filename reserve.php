<?php include 'header.php'; ?>

<?php
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';
$route = $_GET['route'] ?? '';

if ($route) {
    $parts = explode('-', $route);
    $from = $parts[0] ?? '';
    $to = $parts[1] ?? '';
}
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">
            Bus Ticket Reservation
        </h2>

        <form action="save_reservation.php" method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">From</label>
                    <input
                        type="text"
                        name="from"
                        class="form-control"
                        value="<?= htmlspecialchars($from) ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">To</label>
                    <input
                        type="text"
                        name="to"
                        class="form-control"
                        value="<?= htmlspecialchars($to) ?>"
                        required>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Travel Date</label>
                    <input
                        type="date"
                        name="travel_date"
                        class="form-control"
                        value="<?= htmlspecialchars($date) ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Number of Seats</label>
                    <input
                        type="number"
                        name="seats"
                        class="form-control"
                        min="1"
                        value="1"
                        required>
                </div>

            </div>

            <hr>

            <h4 class="mb-3">Passenger Information</h4>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="fullname"
                    class="form-control"
                    required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required>
                </div>

            </div>

            <button type="submit" class="btn btn-warning btn-lg">
                Confirm Reservation
            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>
<?php

$conn = new mysqli("localhost", "root", "", "busticket");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$from = $_POST['from'];
$to = $_POST['to'];
$travel_date = $_POST['travel_date'];
$seats = $_POST['seats'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$sql = "INSERT INTO reservations
(from_city,to_city,travel_date,seats,fullname,phone,email)
VALUES (?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssisss",
    $from,
    $to,
    $travel_date,
    $seats,
    $fullname,
    $phone,
    $email
);

$stmt->execute();

echo "
<div style='padding:40px;text-align:center'>
    <h2>Reservation Successful ✅</h2>
    <p>Your ticket has been reserved.</p>
    <a href='index.php'>Back Home</a>
</div>
";
?>
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_city VARCHAR(100),
    to_city VARCHAR(100),
    travel_date DATE,
    seats INT,
    fullname VARCHAR(150),
    phone VARCHAR(50),
    email VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);