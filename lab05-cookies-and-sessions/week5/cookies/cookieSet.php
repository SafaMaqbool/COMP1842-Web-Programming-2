<?php setcookie( "user", "matt", time()+3600); ?>
<html>
<head>
    <title>Set a cookie</title>
</head>
<body>
<?php
if (isset($_COOKIE["user"])) {
    echo "Welcome back " . $_COOKIE["user"];
} else {
    echo "The cookie has been sent. Refresh the page to read it.";
}
?>
</body>
</html>
