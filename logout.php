<?php
session_start();

// Unset session variables
$_SESSION = [];

// Destroy session
session_destroy();

// Optional: regenerate session id
session_regenerate_id(true);

header("Location: login.php");
exit;
