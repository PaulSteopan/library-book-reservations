<?php
require "header.php";
?>

<!-- when user logs in -->
<h2>Welcome, <?php echo htmlentities($_SESSION['firstname']); ?></h2>

<p><a href="search.php">Search for a book</a></p>
<p><a href="reserved.php">View my reserved books</a></p>

<?php require "footer.php"; ?>
