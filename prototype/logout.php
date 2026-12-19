<?php
require_once "includes/init.php";

// Άδειασμα του session, διαγραφή του cookie και καταστροφή του session
$_SESSION = [];
setcookie("PHPSESSID", "", time() - 3600, "/");
session_destroy();

redirect("index.php");
?>
