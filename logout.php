<?php
session_start();
session_unset();
session_destroy();

// Ab seedha wahi file dhoondo jo sath padi hai
header("Location: login.php");
exit();
?>