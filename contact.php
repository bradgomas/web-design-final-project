<?php
include 'db_connect.php';

$feedback = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = pg_escape_string($conn, $_POST['name']);
    $email   = pg_escape_string($conn, $_POST['email']);
    $message = pg_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO messages (name, email, message)
            VALUES ('$name', '$email', '$message')";

    $result = pg_query($conn, $sql);

    if ($result) {
        $feedback = "<p class='success-msg'>Message sent successfully! We will get back to you soon.</p>";
    } else {
        $feedback = "<p class='error-msg'>Error: " . pg_last_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Sharp Cuts Barbershop - Contact</title>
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
        <h1>Contact Us</h1>
        <p>Have a question about our services or walk-in hours? Send us a message below.</p>
        <br>

        <?php echo $feedback; ?>

        <form action="contact.php" method="POST">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 Sharp Cuts Barbershop. All rights reserved.</p>
    </footer>
</body>

</html>
