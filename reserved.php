<?php
require "header.php";

$user = $conn->real_escape_string($_SESSION['username']);

// Query to get the reserved books for the logged-in user
$sql = "SELECT Books.ISBN, BookTitle, Author, ReservedDate
        FROM Reservations
        JOIN Books ON Reservations.ISBN = Books.ISBN
        WHERE Reservations.Username='$user'
        ORDER BY ReservedDate";

$result = $conn->query($sql);
?>

<h2>My Reserved Books</h2>

<?php
if (!$result) {
    echo "<p class='error'>Error: " . htmlentities($conn->error) . "</p>";
} elseif ($result->num_rows == 0) {
    echo "<p>You have no reserved books.</p>";
} else {

    echo "<table>";
    echo "<tr><th>ISBN</th><th>Title</th><th>Author</th><th>Date Reserved</th><th>Remove</th></tr>";

    # Loop through the reserved books and display them in a table
    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . htmlentities($row['ISBN']) . "</td>";
        echo "<td>" . htmlentities($row['BookTitle']) . "</td>";
        echo "<td>" . htmlentities($row['Author']) . "</td>";
        echo "<td>" . htmlentities($row['ReservedDate']) . "</td>";
        echo "<td>";
        echo '<form method="post" action="remove.php">';
        echo '<input type="hidden" name="isbn" value="' . htmlentities($row['ISBN']) . '">';
        echo '<input type="submit" value="Remove">';
        echo '</form>';
        echo "</td></tr>";
    }

    echo "</table>";
}

require "footer.php";
?>
