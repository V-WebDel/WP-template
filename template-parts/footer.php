<?php
  $main = get_field('main', 'option');
  $logotype = $main['logotype'];
  $copyright = get_field('copyright', 'option');
?>

<footer class="footer">
  <div class="footer__wrap">
    <div class="footer__block footer__block--copy">
      <a class="logo footer__logo" href="<?php echo get_home_url(); ?>">
        <img src="<?php echo $logotype['url'] ?>" alt="<?php echo $logotype['alt'] ?>">
      </a>
      <div class="footer__text footer__text--copy"><?php echo date ( 'Y' ) ; ?> <?php echo $copyright; ?></div>
      <svg aria-hidden="true">
        <use xlink:href="<?php echo get_template_directory_uri() ?>/assets/img/sprite.svg#chevron-down"></use>
      </svg>
    </div>
  </div>
</footer>