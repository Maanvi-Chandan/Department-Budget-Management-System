<?php
session_start();
session_unset();
session_destroy();

// Prevent browser caching old sessions
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Redirect back to login
header("Location: index.php");
exit();
?>
