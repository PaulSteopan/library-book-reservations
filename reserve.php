<?php
require "header.php";

if (isset($_POST['isbn'])) {

    $isbn = $conn->real_escape_string($_POST['isbn']);
    $user = $conn->real_escape_string($_SESSION['username']);

    // Check if the book is already reserved
    $result = $conn->query("SELECT BookTitle, Reserved FROM Books WHERE ISBN='$isbn'");
    $row = $result->fetch_assoc();

    // If the book is not found or already reserved, show an error message
    if (!$row) {
        echo "<p class='error'>Book not found.</p>";
    } elseif ($row['Reserved'] != 'N') {
        echo "<p class='error'>Sorry, that book is already reserved.</p>";
    } else {
        // Save the reservation with today's date, then mark the book as reserved
        $sql = "INSERT INTO Reservations (ISBN, Username, ReservedDate)
                VALUES ('$isbn', '$user', CURDATE())";

        // If the reservation is successful, update the book's reserved status and show a success message
        if ($conn->query($sql)) {
            $conn->query("UPDATE Books SET Reserved='Y' WHERE ISBN='$isbn'");
            echo "<p class='success'>You have reserved: " . htmlentities($row['BookTitle']) . "</p>";
        } else {
            echo "<p class='error'>Could not reserve the book: " . htmlentities($conn->error) . "</p>";
        }
    }

} else {
    echo "<p class='error'>No book selected.</p>";
}

echo '<p><a href="search.php">Back to search</a> | <a href="reserved.php">My reservations</a></p>';

require "footer.php";
?>
