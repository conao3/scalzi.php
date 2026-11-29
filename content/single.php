<?php if (have_posts()): ?>
    <?php while (have_posts()): ?>
        <?php the_post(); ?>
        <?php scalzi_article_load(get_post_format()); ?>
        <?php comments_template('/content/parts/comments.php'); ?>
    <?php endwhile; ?>
<?php else: ?>
    <?php scalzi_article_load('none'); ?>
<?php endif; ?>
