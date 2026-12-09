<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link rel="stylesheet" href="jokes.css">
        <title><?=$title?></title>
    </head>
    <body>
        <nav class="navbar navbar-expand-md navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php"><i class="fa-solid fa-face-laugh-squint"></i> Internet Joke Database</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?controller=joke&amp;action=list">Jokes List</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?controller=joke&amp;action=edit">Add a new Joke</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?controller=author&amp;action=registrationForm">Register</a></li>
                        <?php if ($loggedin): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?controller=login&amp;action=logout">Log out</a></li>
                        <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?controller=login&amp;action=login">Log in</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="container my-4">
            <?=$output?>
        </main>
        <footer class="container text-muted small pb-4">&copy; IJDB 2026</footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
