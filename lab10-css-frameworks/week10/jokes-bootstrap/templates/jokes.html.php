<p class="lead"><?=$totalJokes?> jokes have been submitted to the Internet Joke Database.</p>

<?php foreach($jokes as $joke): ?>
    <div class="card mb-3">
        <div class="card-body">
            <p class="card-text fs-5"><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></p>
            <p class="card-subtitle text-muted mb-2">
                by <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8'); ?>"><?=htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8'); ?></a>
                on <?php
                    $date = new DateTime($joke['jokedate']);
                    echo $date->format('jS F Y');
                ?>
            </p>

            <?php if (empty($joke) || $userId == $joke['authorId']): ?>
            <a class="btn btn-sm btn-outline-primary" href="index.php?action=edit&id=<?=$joke['id']?>"><i class="fa-solid fa-pen"></i> Edit</a>

            <form class="d-inline" action="index.php?action=delete" method="post">
                <input type="hidden" name="id" value="<?=$joke['id']?>">
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Delete</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
