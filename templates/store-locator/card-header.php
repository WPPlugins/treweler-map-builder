<?php
/**
 * Extended Store Locator: Card Header
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/card-header.php.
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.treweler.com/document/template-structure/
 * @package     Treweler\Templates
 * @version     1.16
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly
}
?>

<?php do_action( 'twer_extended_store_locator_card_header_start' ); ?>
<div class="twer-cart-head row align-items-center js-twer-cart-head">
    <div class="col-auto">
		<?php do_action( 'twer_extended_store_locator_card_header_left_col_start' ); ?>
			<button type="button" class="twer-btn-close js-twer-store-locator-card-close"></button>
		<?php do_action( 'twer_extended_store_locator_card_header_left_col_end' ); ?>
    </div>
    <div class="col d-flex justify-content-end align-items-center">
	<?php do_action( 'twer_extended_store_locator_card_header_right_col_start' ); ?>
      <?php if ( $enable_copy_link ) { ?>
          <div class="twer-copy-marker-link js-twer-marker-link-id-wrap">
            <button type="button" class="btn twer-btn-copy-link js-twer-marker-link-id">
              <?php echo $icon; ?>
              <div class="twer-copy-marker-link__message js-twer-marker-link-id-message"
                  data-twer-error="<?php echo esc_attr( $copy_message_error ); ?>"
                  data-twer-success="<?php echo esc_attr( $copy_message_success ); ?>"
                  data-twer-default="<?php echo esc_attr( $copy_message ); ?>">
                <?php echo esc_html( $copy_message ); ?>
              </div>
            </button>
          </div>
      <?php } ?>
	  
	  

	  <?php do_action( 'twer_extended_store_locator_card_header_right_col_end' ); ?>
    </div>
</div>
<?php do_action( 'twer_extended_store_locator_card_header_end' ); ?>