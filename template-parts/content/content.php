<article class="page-content">
  <div class="container">

    <div class="date"><?php echo get_the_date('l, F j, Y'); ?></div>
    <h3 class="title"><?php the_title(); ?></h3>
    <div class="content">
      <?php the_content(); ?>
    </div>
    <div class="meta-data">
      Posted by <span class="post-item__author"><?php the_author(); ?> </span>at <span class="post-item__time"><?php echo get_the_time(); ?></span>
    </div>

  </div>
</article>