<?php
session_start();
session_unset();
session_destroy();
echo "<h1>System Reset Ho Gaya!</h1>";
echo "<a href='login.php'>Ab Yahan Click Karke Login Karein</a>";
?>