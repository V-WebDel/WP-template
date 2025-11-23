<?php
/**
 * Code
 *
 * @package      Code HTML-CSS-JS
 * @author       Viktor
 * @since        1.0.0
 * @license      GPL-2.0+
**/

  $code = get_field( 'code' );
  $html = $code['html'];
  $css = $code['css'];
  $js = $code['js'];
?>

<div>
  <?php echo $html; ?>
</div>

<style>
  <?php echo $css; ?>
</style>

<script>
  <?php echo $js; ?>
</script>