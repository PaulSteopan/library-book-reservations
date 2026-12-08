<?php
$public_page = true;
require "header.php";

$errors = array();
$fields = array('username', 'password', 'confirm', 'firstname', 'surname',
                'address1', 'address2', 'city', 'telephone', 'mobile');

// Keep what the user typed if there is an error
foreach ($fields as $f) {
    $$f = isset($_POST[$f]) ? trim($_POST[$f]) : "";
}

if (isset($_POST['username'])) {

    // Validate that all details are entered
    foreach ($fields as $f) {
        if ($$f == "") {
            $errors[] = "Please enter a value for $f.";
        }
    }

    // Mobile: numeric and 10 characters
    if ($mobile != "" && (!ctype_digit($mobile) || strlen($mobile) != 10)) {
        $errors[] = "Mobile number must be numeric and 10 digits long.";
    }

    // Password: six characters and confirmation
    if ($password != "" && strlen($password) != 6) {
        $errors[] = "Password must be 6 characters.";
    }
    if ($password != $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Username must be unique
    if (count($errors) == 0) {
        $u = $conn->real_escape_string($username);
        $result = $conn->query("SELECT Username FROM Users WHERE Username='$u'");
        if ($result->num_rows > 0) {
            $errors[] = "That username is already taken.";
        }
    }

    // if all good insert the user
    if (count($errors) == 0) {
        $u  = $conn->real_escape_string($username);
        $p  = $conn->real_escape_string($password);
        $fn = $conn->real_escape_string($firstname);
        $sn = $conn->real_escape_string($surname);
        $a1 = $conn->real_escape_string($address1);
        $a2 = $conn->real_escape_string($address2);
        $c  = $conn->real_escape_string($city);
        $t  = $conn->real_escape_string($telephone);
        $m  = $conn->real_escape_string($mobile);

        $sql = "INSERT INTO Users
                (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile)
                VALUES ('$u', '$p', '$fn', '$sn', '$a1', '$a2', '$c', '$t', '$m')";

        # if registration is successful, show a success message and link to login page
        if ($conn->query($sql)) {
            echo "<p class='success'>Registration successful - <a href='login.php'>Login here</a></p>";
            require "footer.php";
            exit;
        } else {
            $errors[] = "Could not register: " . $conn->error;
        }
    }
}

foreach ($errors as $e) {
    echo "<p class='error'>" . htmlentities($e) . "</p>";
}
?>

<h2>Register</h2>

<form method="post">
    <p>Username:</p>
    <input type="text" name="username" value="<?php echo htmlentities($username); ?>">

    <p>Password (6 characters):</p>
    <input type="password" name="password">

    <p>Confirm Password:</p>
    <input type="password" name="confirm">

    <p>First Name:</p>
    <input type="text" name="firstname" value="<?php echo htmlentities($firstname); ?>">

    <p>Surname:</p>
    <input type="text" name="surname" value="<?php echo htmlentities($surname); ?>">

    <p>Address Line 1:</p>
    <input type="text" name="address1" value="<?php echo htmlentities($address1); ?>">

    <p>Address Line 2:</p>
    <input type="text" name="address2" value="<?php echo htmlentities($address2); ?>">

    <p>City:</p>
    <input type="text" name="city" value="<?php echo htmlentities($city); ?>">

    <p>Telephone:</p>
    <input type="text" name="telephone" value="<?php echo htmlentities($telephone); ?>">

    <p>Mobile (10 digits):</p>
    <input type="text" name="mobile" value="<?php echo htmlentities($mobile); ?>">

    <p><input type="submit" value="Register"></p>
</form>

<?php require "footer.php"; ?>
