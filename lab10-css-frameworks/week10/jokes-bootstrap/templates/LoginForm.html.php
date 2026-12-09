<?php
if (isset($errorMessage)):
echo '<div class="alert alert-danger">Sorry, your username and password could not be found.</div>'; endif;
?>
<form class="col-md-6" method="post" action="index.php?controller=login&amp;action=loginsubmit">
    <div class="mb-3">
        <label for="email" class="form-label">Your email address</label>
        <input type="text" id="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Your password</label>
        <input type="password" id="password" name="password" class="form-control">
    </div>
    <input type="submit" name="login" value="Log in" class="btn btn-primary"> </form>
<p class="mt-3">Don't have an account? <a href="index.php?controller=author&amp;action=registrationForm">Click here to register</a></p>
