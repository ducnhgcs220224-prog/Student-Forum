<?php // File: templates/jokes.html.php ?>

<?php if (!empty($jokes)): ?>
    <?php foreach ($jokes as $joke): ?>
        <blockquote>
            <p>
                <?php // Hiển thị nội dung joke ?>
                <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
                
                <?php // Hiển thị tác giả (từ Tuần 6A) ?>
                (by
                <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8');?>">
                    <?=htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8'); ?>
                </a>)

                <?php // Hiển thị link Edit (từ Tuần 6B) ?>
                <a href="editjoke.php?id=<?= htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8') ?>">Edit</a>
            </p>

            <?php // Form Delete (từ Tuần 5) ?>
            <form action="deletejoke.php" method="post">
                <input type="hidden" name="id" value="<?= htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="submit" value="Delete">
            </form>
        </blockquote>
    <?php endforeach; ?>
<?php else: ?>
    <p>No jokes found.</p>
<?php endif; ?>