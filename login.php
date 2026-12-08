<?php
$public_page = true;
require "header.php";

$error = "";

# Handle login form submission
if (isset($_POST['username']) && isset($_POST['password'])) {

    #connect to the database
    $u = $conn->real_escape_string(trim($_POST['username']));
    $p = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT Username, FirstName FROM Users
            WHERE Username='$u' AND Password='$p'";

    $result = $conn->query($sql);

    # If login is successful redirect to index.php
    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['username'] = $row['Username'];
        $_SESSION['firstname'] = $row['FirstName'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<h2>Login</h2>

<!-- Display error message if login fails -->
<?php if ($error != "") echo "<p class='error'>" . htmlentities($error) . "</p>"; ?>

<!-- create the login form -->
<form method="post">
    <p>Username:</p>
    <input type="text" name="username">

    <p>Password:</p>
    <input type="password" name="password">

    <p><input type="submit" value="Login"></p>
</form>

<p>New user? <a href="register.php">Register here</a></p>

<?php require "footer.php"; ?>
