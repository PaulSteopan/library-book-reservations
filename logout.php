<!-- bring user back to login page after logging out -->
<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
?>
