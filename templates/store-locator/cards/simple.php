<?php
/**
 * Extended Store Locator: Simple Card
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/cards/simple.php.
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.treweler.com/document/template-structure/
 * @package     Treweler\Templates
 * @version     1.13
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly
}
?>

<template id="js-twer-store-locator-simple-card">
  <figure <?php twer_card_class(); ?>>
      <div class="twer-store-locator-card__body">
        <?php do_action( 'twer_extended_store_locator_card_header' ); ?>
        <figcaption class="twer-wrap-custom-fields">
            <div class="twer-custom-fields js-twer-store-locator-custom-fields clearfix"></div>
        </figcaption>
      </div>
  </figure>
</template>
