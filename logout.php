<?php
session_start();
session_destroy(); // ends the session
header("Location: login.php?msg=logout"); // redirect to login with message
exit;
?>