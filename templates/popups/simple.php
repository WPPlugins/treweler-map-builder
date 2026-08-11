<?php
/**
 * Simple Popups Templates
 *
 * This template can be overridden by copying it to yourtheme/treweler/popups/simple.php.
 *
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.treweler.com/document/template-structure/
 * @package Treweler\Templates
 * @version 1.16
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}
?>

<template id="js-twer-popup-template">
  <div class="twer-popup__wrap js-twer-popup__wrap">
    <button type="button" class="btn js-twer-close-popup-btn twer-close-popup-btn "><svg class="twer-svg-icon" width="10" height="10"><use xlink:href="#close"></use></svg></button>
    <div class="twer-popup__body">
      <div class="twer-popup__row">
        <div class="twer-popup__col twer-popup__col--image js-twer-popup-image js-twer-popup-image-top">
              <div class="twer-popup__image js-twer-popup-image-wrap"><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt=""></div>
          </div>
        <div class="twer-popup__col twer-popup__col--description js-twer-popup-desc">
          <div class="twer-popup-inner js-twer-popup-desc-inner">
              <div class="twer-wrap-custom-fields">
                <div class="twer-custom-fields js-twer-popup-custom-fields clearfix"></div>
              </div>
          </div>
        </div>
        <div class="twer-popup__col twer-popup__col--image js-twer-popup-image js-twer-popup-image-right">
          <div class="twer-popup__image js-twer-popup-image-wrap"><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt=""></div>
        </div>
      </div>
    </div>
  </div>
</template>


