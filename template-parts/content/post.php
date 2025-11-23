<article class="post-item">

  <div class="post-item__date"><?php echo get_the_date('l, F j, Y'); ?></div>
  <h3 class="post-item__title">
    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
  </h3>
  <div class="post-item__content content">
    <?php the_content(); ?>
  </div>
  
</article>