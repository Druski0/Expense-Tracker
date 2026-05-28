<?php

session_start();

// Destroy the session to log the user out
session_unset(); 
session_destroy(); 


header("Location: admin_login.php");
exit;
?>
