<?php
/**
 * Search In Browser Viewport Control Template
 *
 * This template can be overridden by copying it to yourtheme/treweler/controls/search-in-viewport.php.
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

<template id="js-twer-search-in-viewport-template">
  <div class="twer-mapbox-control twer-search-in-viewport js-twer-search-in-viewport">
      <div class="row m-0 align-items-center fs-0 lh-0">
          <div class="col-auto p-0">
              <div class="custom-control custom-switch custom-switch-fixed">
                  <input type="hidden" value="">
                  <input type="checkbox" class="custom-control-input custom-control-input--gray js-twer-search-in-viewport-checkbox" value="no" id="search-in-viewport">
                  <label class="custom-control-label custom-control-label--gray" for="search-in-viewport"></label>
              </div>
          </div>
          <div class="col p-0">
              <label class="m-0 js-twer-search-in-viewport-label twer-search-in-viewport-label" for="search-in-viewport"></label>
          </div>
      </div>
  </div>
</template>


