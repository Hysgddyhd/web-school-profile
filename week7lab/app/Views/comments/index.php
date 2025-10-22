<h2><?= esc($title) ?></h2>

<?php if ($comments_list !== []): ?>

    <?php foreach ($comments_list as $comment_item): ?>

        <h3><?= esc($comments_item['title']) ?></h3>

        <div class="main">
            <?= esc($comments_item['body']) ?>
        </div>
        <p><a href="/comments/<?= esc($comments_item['name'], 'url') ?>">View comments</a></p>

    <?php endforeach ?>

<?php else: ?>

    <h3>No comments</h3>

    <p>Unable to find any comments for you.</p>

<?php endif ?>
