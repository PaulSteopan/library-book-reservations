<?php
// Common header - include at the top of every page.
// Pages that don't need login (login, register) set $public_page = true before including this.
session_start();
require_once "config.php";

if (!isset($public_page) && !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlentities($site_title); ?></title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . "/style.css"); ?>">
</head>
<body>

<div class="header">
  <div class="header-inner">
    <h1><?php echo htmlentities($site_title); ?></h1>

    <div class="nav">
    <?php if (isset($_SESSION['username'])) { ?>
        <a href="index.php">Home</a>
        <a href="search.php">Search Books</a>
        <a href="reserved.php">My Reservations</a>
        <a href="logout.php">Logout (<?php echo htmlentities($_SESSION['username']); ?>)</a>
    <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php } ?>
    </div>
  </div>
</div>

<div class="content">