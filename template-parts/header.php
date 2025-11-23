<?php
  $main = get_field('main', 'option');
  $logotype = $main['logotype'];
  $first_button = $main['first_button'];
  $second_button = $main['second_button'];
?>

<header class="header">
  <div class="header__wrap">
    <div class="header__logo">
      <a class="logo" href="<?php echo get_home_url(); ?>">
        <img src="<?php echo $logotype['url'] ?>" alt="<?php echo $logotype['alt'] ?>">
      </a>
    </div>
    <button class="header__open-menu open-menu" type="button" aria-label="Open menu" tabindex>
      <span class="open-menu__line"></span>
      <span class="IH">Open menu</span>
    </button>
    <div class="header__inner">
      <div class="header__menu">
        <?php
          if (has_nav_menu('header-menu')) {
            wp_nav_menu( [
              'theme_location'  => 'header-menu',
              'menu' => 'Header menu',
              'container' => 'ul',
              'menu_class' => 'main-menu',
              'depth' => 1,
            ] );
          }
        ?>
        <div class="header__links header__links--inner">
          <span class="btn btn--inverse link-login" data-stulys="<?php echo $first_button['link'] ?>"><?php echo $first_button['name'] ?></span>
        </div>
        <button class="header__close-menu close-menu" type="button" aria-label="Close menu" tabindex="1">
          <span class="close-menu__line"></span>
          <span class="IH">Close menu</span>
        </button>
      </div>
      <div class="header__links header__links--external">
        <span class="no-btn link-login" data-stulys="<?php echo $first_button['link'] ?>"><?php echo $first_button['name'] ?></span>
        <span class="btn btn--inverse link-tryit" data-stulys="<?php echo $second_button['link'] ?>"><?php echo $second_button['name'] ?>
          <svg aria-hidden="true">
            <use xlink:href="<?php echo get_template_directory_uri() ?>/assets/img/sprite.svg#arrow-right"></use>
          </svg>
        </span>
      </div>
    </div>
  </div>
</header>