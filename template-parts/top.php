<?php
  $top = get_field('top');
  $image = $top['image'];
  $content = $top['content'];
  $button_1 = $top['button_1'];
  $button_2 = $top['button_2'];
?>

<section class="section top">
  <div class="container">
    <div class="top__wrap">
      <img class="top__image" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" title="<?php echo $image['title']; ?>">
      <h1 class="top__title"><?php echo $content['title']; ?></h1>
      <div class="top__inner">
        <p class="top__meta"><?php echo $content['meta']; ?></p>
        <?php if( $content['text'] ) : ?>
          <?php echo $content['text']; ?>
        <?php endif; ?>
      </div>
      <div class="top__btns btns">
        <?php if( $button_1['name'] ) : ?>
          <button class="btn btn--icon"><?php echo $button_1['name']; ?></button>
        <?php endif; ?>
        <?php if( $button_2['name'] ) : ?>
          <button class="btn btn--icon"><?php echo $button_2['name']; ?></button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>