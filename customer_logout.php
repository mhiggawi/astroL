<?php
session_start();

// Only clear customer session variables
unset($_SESSION["customer_logged_in"]);
unset($_SESSION["customer_id"]);
unset($_SESSION["customer_name"]);
unset($_SESSION["customer_phone"]);

// Destroy the session
session_destroy();

// Redirect to customer login page
header("location: customer_login.php");
exit;
?>
