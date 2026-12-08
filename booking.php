<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_name  = pg_escape_string($conn, $_POST['client_name']);
    $client_email = pg_escape_string($conn, $_POST['client_email']);
    $service      = pg_escape_string($conn, $_POST['service']);
    $booking_date = pg_escape_string($conn, $_POST['booking_date']);
    $booking_time = pg_escape_string($conn, $_POST['booking_time']);

    $sql = "INSERT INTO bookings (client_name, client_email, service, booking_date, booking_time)
            VALUES ('$client_name', '$client_email', '$service', '$booking_date', '$booking_time')";

    $result = pg_query($conn, $sql);

    if ($result) {
        $message = "<p class='success-msg'>Appointment booked successfully! We look forward to seeing you.</p>";
    } else {
        $message = "<p class='error-msg'>Error: " . pg_last_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Sharp Cuts Barbershop - Book Now</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <div class="logo">Sharp Cuts</div>
        <nav>
            <ul>
                <li><a href="home.html">Home</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="about us.html">About Us</a></li>
                <li><a href="booking.php">Book Now</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Book an Appointment</h1>
        <p>Select your preferred service, date, and time below.</p>
        <br>

        <?php echo $message; ?>

        <form action="booking.php" method="POST">
            <label for="client_name">Full Name:</label>
            <input type="text" id="client_name" name="client_name" required>

            <label for="client_email">Email Address:</label>
            <input type="email" id="client_email" name="client_email" required>

            <label for="service">Select Service:</label>
            <select id="service" name="service" required>
                <option value="Classic Haircut">Classic Haircut ($25)</option>
                <option value="Fade & Line Up">Fade & Line Up ($30)</option>
                <option value="Beard Trim & Shave">Beard Trim & Shave ($20)</option>
                <option value="Full Combo">Full Combo ($45)</option>
            </select>

            <label for="booking_date">Preferred Date:</label>
            <input type="date" id="booking_date" name="booking_date" required>

            <label for="booking_time">Preferred Time:</label>
            <input type="time" id="booking_time" name="booking_time" required>

            <button type="submit">Confirm Booking</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 Sharp Cuts Barbershop. All rights reserved.</p>
    </footer>
</body>

</html>
