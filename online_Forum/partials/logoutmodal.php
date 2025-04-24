<?php
echo "logging you out. Please wait...";
session_start();

// Clear the session
session_unset();
session_destroy();

// Redirect to login page
header("Location: /php_practice/online_Forum/OForum.php");
exit();
?>