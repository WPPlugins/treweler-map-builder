<?php
/**
 * Extended Store Locator: Gallery Card
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/cards/gallery.php.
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

<template id="js-twer-store-locator-gallery-card">
    <figure <?php twer_card_class( 'twer-store-locator-card--has-media' ); ?>>
        <div class="twer-store-locator-card__body">
          <?php do_action( 'twer_extended_store_locator_card_header' ); ?>

            <div class="twer-store-locator-card__gallery js-twer-store-locator-gallery">
                <div class="twer-store-locator-card__gallery-inner">
                    <a href="#" class="twer-store-locator-card__gallery__item no-event js-twer-store-locator-gallery-feature-image-link" title="">
                        <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" loading="lazy" class="js-twer-store-locator-image" alt="">
                        <div class="twer-popup__indicate js-twer-store-locator-indicate"></div>
                    </a>
                    <div class="js-twer-store-locator-gallery-list hide"></div>
                </div>
            </div>

            <figcaption class="twer-wrap-custom-fields">
                <div class="twer-custom-fields js-twer-store-locator-custom-fields clearfix"></div>
            </figcaption>
        </div>
    </figure>
</template>
