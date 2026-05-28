<?php

session_start();

// Destroy the session to log the user out
session_unset(); 
session_destroy(); 


header("Location: portal.php");
exit;
?>
