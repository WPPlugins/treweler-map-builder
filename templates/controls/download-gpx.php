<?php
/**
 * Download GPX button Control Template
 *
 * This template can be overridden by copying it to yourtheme/treweler/controls/download-gpx.php.
 *
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.treweler.com/document/template-structure/
 * @package Treweler\Templates
 * @version 1.23
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}
?>

<template id="js-twer-download-gpx-template">
    <div class="mapboxgl-ctrl mapboxgl-ctrl-group--reset mapboxgl-ctrl-group--twer-style">
        <button type="button" aria-label="<?php esc_attr_e('Download GPX','treweler'); ?>" aria-disabled="false" class="js-twer-download-gpx btn btn-md btn-light btn-light--classic pr-3 pl-3 d-flex align-items-center justify-content-center"><svg class="twer-icon mr-2" width="15" height="15"><use xlink:href="#gpx-download-icon"></use></svg><?php esc_html_e('Download GPX','treweler'); ?></button>
    </div>
</template>


