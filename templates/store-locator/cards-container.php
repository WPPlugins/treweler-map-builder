<?php
/**
 * Extended Store Locator: Cards Container Wrapper Panel
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/cards-container.php.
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

<div id="js-twer-cards-container" <?php twer_cards_container_class(); ?>></div>
<div id="sentinel"></div>
