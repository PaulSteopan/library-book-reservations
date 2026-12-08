<?php
require "header.php";

if (isset($_POST['isbn'])) {

    $isbn = $conn->real_escape_string($_POST['isbn']);
    $user = $conn->real_escape_string($_SESSION['username']);

    // Only delete this user's own reservation
    $conn->query("DELETE FROM Reservations WHERE ISBN='$isbn' AND Username='$user'");

    if ($conn->affected_rows > 0) {
        // Make the book available again
        $conn->query("UPDATE Books SET Reserved='N' WHERE ISBN='$isbn'");
        echo "<p class='success'>Reservation removed.</p>";
    } else {
        echo "<p class='error'>Reservation not found.</p>";
    }

} else {
    echo "<p class='error'>No book selected.</p>";
}

echo '<p><a href="reserved.php">Back to my reservations</a></p>';

require "footer.php";
?>
