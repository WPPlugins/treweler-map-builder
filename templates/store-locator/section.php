<?php
/**
 * Extended Store Locator: Section Panel
 * This template can be overridden by copying it to yourtheme/treweler/store-locator/section.php.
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

<div class="twer-map-wrap__cell twer-store-locator-panel col-auto twer-store-locator-panel--left p-0 d-md-none twer-store-locator-panel--top">
    <div class="twer-store-locator-panel__container">
        <div class="twer-store-locator-panel__main">
            <div class="twer-store-locator-panel__header">
                <div class="mapboxgl-control-container">
                    <div class="mapboxgl-ctrl-top-left" style="position: relative">
                        <div id="js-twer-extended-store-locator-mobile"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if('middle' === twerGetStoreLocatorSidebarOpenButtonPosition()) { ?>
    <button type="button" class="d-none twer-store-locator-panel-btn-toggle-fly twer-store-locator-panel-btn-toggle twer-store-locator-panel-btn-toggle-open <?php printf('twer-store-locator-panel-btn-toggle--%s', twerStoreLocatorGetSidebarPosition()); ?>" id="js-twer-store-locator-panel-btn-open"></button>
<?php } ?>
<aside <?php twerStoreLocatorSidebarClass('twer-store-locator-panel--bottom p-0'); ?> id="js-twer-store-locator-panel">

    <div class="twer-store-locator-panel__container">
        <div class="twer-stoke-locator-swipe-line d-md-none js-twer-stoke-locator-swipe-line"></div>

        <?php
        $map_id             = twer_get_map_id();
        $store_locator_sidebar_grid =  get_post_meta($map_id,'_treweler_store_locator_sidebar_grid', true);

        ?>
        <div class="js-twer-store-locator-panel-main twer-store-locator-panel__main <?php if($store_locator_sidebar_grid === 'two-col') { echo 'twer-store-locator-panel--grid-2'; } ?>">
            <div class="twer-store-locator-preloader" id="js-twer-store-locator-preloader"><div class="twer-store-locator-preloader__icon"></div></div>
            <div class="twer-store-locator-panel__header" id="js-twer-store-locator-header">
                <div class="mapboxgl-control-container">
                    <div class="mapboxgl-ctrl-top-left">
                        <div id="js-twer-extended-store-locator"></div>
                    </div>
                </div>
            </div>
            <div class="twer-store-locator-panel__body" id="js-twer-store-locator-cards-area">
                <div class="twer-stoke-locator-swipe-line d-md-none js-twer-stoke-locator-swipe-line"></div>
              <?php
              /**
               * twer_extended_store_locator_body hook.
               *
               * @hooked twer_output_store_locator_no_results_message - 10 (outputs no results message)
               * @hooked twer_output_store_locator_cards_container - 11 (outputs cards container)
               */
              do_action( 'twer_extended_store_locator_body' );
              ?>
            </div>
        </div>

        <div id="js-twer-store-locator-details" class="d-none twer-store-locator-panel__details">
            <div class="twer-store-locator-panel__overlap hide" id="js-twer-store-locator-card-detail-area"></div>
            <section class="twer-store-locator-panel__filters <?php echo twerGetFiltersShowType() !== 'details' ? 'hide' : ''; ?>" id="js-twer-store-locator-filters-area">
                <form action="/" method="post" class="twer-filters" id="js-twer-filters-form">
                    <header class="d-none d-md-block twer-filters__header <?php echo twerGetFiltersShowType() === 'details' ? 'hide' : ''; ?>" id="js-twer-filters-header">
                        <button type="button" class="twer-btn-close js-twer-filters-close twer-btn-close-filter"></button>
                    </header>
                    <div class="twer-filters__body">
                        <div class="twer-filters__inner-header d-md-none">
                            <button type="button" class="twer-btn-close js-twer-filters-close twer-btn-close-filter"></button>
                        </div>
                        <div id="js-twer-filters">
                            <div class="twer-store-locator-no-results-message p-0 pt-4">
                                <div class="twer-store-locator-no-results-message__title m-0"><?php echo esc_html__( 'Filters not found', 'treweler' ); ?></div>
                            </div>
                        </div>
                    </div>

                  <?php
                      /**
                       * twer_extended_store_locator_filter_panel hook.
                       *
                       * @hooked twer_output_store_locator_filter_panel_footer - 10 (outputs filters footer)
                       */
                      do_action( 'twer_extended_store_locator_filter_panel' );
                  ?>
                </form>
            </section>
            <div class="twer-store-locator-preloader d-none" id="js-twer-store-locator-preloader-details"><div class="twer-store-locator-preloader__icon"></div></div>
            <div class="twer-store-locator-preloader d-none" id="js-twer-store-locator-preloader-details-progress">
                <div class="twer-store-locator-preloader-progress">
                    <div class="progress" style="height: 2px;">
                        <div class="progress-bar" id="js-twer-store-locator-preloader-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="twer-store-locator-preloader-progress__percents" id="js-twer-store-locator-preloader-progress">0%</div>
                </div>
            </div>
        </div>

        <button type="button" class="twer-store-locator-panel-btn-toggle twer-store-locator-panel-btn-toggle-close twer-store-locator-panel-btn-toggle--simple <?php printf('twer-store-locator-panel-btn-toggle--simple--%s', twerStoreLocatorGetSidebarPosition()); ?>" id="js-twer-store-locator-panel-btn-close"></button>
    </div>
</aside>


<div class="twer-toggle-view-store-locator-panel d-md-none" id="js-twer-toggle-view-store-locator-panel">
    <button type="button" class="btn btn-dark twer-btn-toggle-view-store-locator" id="js-twer-btn-toggle-view-store-locator">
        <svg width="11" height="10" class="twer-btn-toggle-view-store-locator-icon-collapse"><use xlink:href="#collapse-panel-icon"></use></svg>
        <svg width="11" height="10" class="twer-btn-toggle-view-store-locator-icon-expand"><use xlink:href="#expand-panel-icon"></use></svg>
    </button>

    <button type="button" class="btn btn-dark twer-btn-close-view-store-locator" id="js-twer-btn-close-view-store-locator">
        <svg width="15" height="15" id="twer-btn-close-view-store-locator-icon-map"><use xlink:href="#close-panel-icon"></use></svg>
    </button>
</div>



