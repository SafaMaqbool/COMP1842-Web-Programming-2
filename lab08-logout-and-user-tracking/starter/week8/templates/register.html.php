<?php if (!empty($errors)) : ?>
<div class="errors">
<p>Your account could not be created, please check the following:</p>
<ul>
<?php foreach ($errors as $error) :?>
        <li><?=$error ?></li>
        <?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<form action="index.php?controller=author&action=registrationformsubmit" method="post">
<label for="name">Your name</label>
<input name="author[name]" id="name" type="text" value="<?=htmlspecialchars($author['name'] ?? '', ENT_QUOTES, 'UTF-8')?>">

<label for="email">Your email address</label>
<input name="author[email]" id="email" type="text" value="<?=htmlspecialchars($author['email'] ?? '', ENT_QUOTES, 'UTF-8')?>">

<label for="password">Password</label>
<input name="author[password]" id="password" type="password" value="<?=htmlspecialchars($author['password'] ?? '', ENT_QUOTES, 'UTF-8')?>">

<input type="submit" name="submit" value="Register account"> </form>
