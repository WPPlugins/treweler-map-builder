<?php
/**
 * Extended Store Locator: Filter Footer
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/filter/footer.php.
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.treweler.com/document/template-structure/
 * @package     Treweler\Templates
 * @version     1.15.4
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly
}
?>

<footer class="twer-filters__footer">
  <div class="row">
    <div class="col-6">
      <button type="button" class="btn btn-outline-danger btn-sm" id="js-twer-filters-reset"><?php _e( 'Clear All', 'treweler' ); ?></button>
    </div>
    <div class="col-6 d-flex align-items-center justify-content-end">
      <button type="button" class="btn btn-light-dark btn-sm twer-filters-results" id="js-twer-filters-results">
          <span class="d-md-none"><?php _e( 'See', 'treweler' ); ?>&nbsp;</span><span id="js-twer-filter-results-counter">0</span>&nbsp;<span class="d-md-none"><?php _e( 'results', 'treweler' ); ?></span><span class="d-none d-md-inline"><?php _e( 'Results Found', 'treweler' ); ?></span>
      </button>
    </div>
  </div>
</footer>
