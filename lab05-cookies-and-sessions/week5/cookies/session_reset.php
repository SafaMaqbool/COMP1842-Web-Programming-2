<?php
session_start();

// remove just one session variable
unset($_SESSION['count']);

// or remove ALL the session data
// session_destroy();

echo "The counter has been reset. <a href='session_page_counter.php'>Back to the counter</a>";
?>
