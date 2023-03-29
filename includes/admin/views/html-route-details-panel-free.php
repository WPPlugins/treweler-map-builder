<?php
/**
 * Route GPX upload settings meta box.
 *
 * @package Treweler/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $post;
$post_id   = isset( $post->ID ) ? $post->ID : '';
$meta_data = twer_get_data( $post_id );

$cust = get_post_meta( $post_id );

$routeLineWidth   = ( isset( $cust["_treweler_route_line_width"] ) && trim( $cust["_treweler_route_line_width"][0] ) != "" ) ? $cust["_treweler_route_line_width"][0] : '';
$routeLineOpacity = ( isset( $cust["_treweler_route_line_opacity"] ) && trim( $cust["_treweler_route_line_opacity"][0] ) != "" ) ? $cust["_treweler_route_line_opacity"][0] : '';
$routeLineDash    = ( isset( $cust["_treweler_route_line_dash"] ) && trim( $cust["_treweler_route_line_dash"][0] ) != "" ) ? $cust["_treweler_route_line_dash"][0] : '';
$routeLineGap     = ( isset( $cust["_treweler_route_line_gap"] ) && trim( $cust["_treweler_route_line_gap"][0] ) != "" ) ? $cust["_treweler_route_line_gap"][0] : '';

$route_latlng   = isset( $cust["_treweler_route_map_latlng"] ) ? $cust["_treweler_route_map_latlng"][0] : '{0.1,0.1}';
$route_zoom     = isset( $cust["_treweler_route_map_zoom"] ) ? $cust["_treweler_route_map_zoom"][0] : 0;
$route_color    = isset( $cust["_treweler_route_line_color"] ) ? $cust["_treweler_route_line_color"][0] : '#438EE4';
$route_coords   = isset( $cust["_treweler_route_line_coords"] ) ? $cust["_treweler_route_line_coords"][0] : '';
$route_gpx      = isset( $cust["_treweler_route_gpx_file"] ) ? $cust["_treweler_route_gpx_file"][0] : '';
$route_gpx_name = isset( $cust["_treweler_route_gpx_file_name"] ) ? $cust["_treweler_route_gpx_file_name"][0] : '';

$custom_color  = get_option( 'treweler_mapbox_colorpicker_custom_color' );
$defaultColors = "#F44336|#EC407A|#E046C6|#B94AEF|#8559FF|#317DFC|#426D7E|#027F71|#008A43|#238C28|#4B7715|#756B11|#C06018|#9B5A45|#505050|#00B0F6|#00C5AF|#00BC5B|#18AF1F|#5DA900|#A19100|#FF7814|#FF5D28|#FFFFFF|#000000|";



ob_start();
$icon = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzIiIGhlaWdodD0iNzEiIHZpZXdCb3g9IjAgMCA3MiA3MSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00My43MzM0IDcuOTkzN0M0MC4yMzI2IDYuNzA0MTQgMzYuNDQ4NSA2IDMyLjUgNkMxNC41NTA4IDYgMCAyMC41NTA4IDAgMzguNUMwIDU2LjQ0OTIgMTQuNTUwOCA3MSAzMi41IDcxQzUwLjQ0OTIgNzEgNjUgNTYuNDQ5MiA2NSAzOC41QzY1IDM1LjAyODQgNjQuNDU1NyAzMS42ODQgNjMuNDQ3OCAyOC41NDc0QzYzLjE0NiAyOC42OTEzIDYyLjgzODYgMjguODI1NCA2Mi41MjYxIDI4Ljk0OTNDNjMuNDgzNCAzMS45NjE3IDY0IDM1LjE3MDUgNjQgMzguNUM2NCA1NS44OTcgNDkuODk3IDcwIDMyLjUgNzBDMTUuMTAzIDcwIDEgNTUuODk3IDEgMzguNUMxIDIxLjEwMyAxNS4xMDMgNyAzMi41IDdDMzYuMjkxNSA3IDM5LjkyNjYgNy42Njk4NyA0My4yOTMzIDguODk3NzJDNDMuNDMwMSA4LjU5MDggNDMuNTc3IDguMjg5MzIgNDMuNzMzNCA3Ljk5MzdaTTQ1LjY2ODUgNTEuODM0TDQ1LjY2ODUgNTEuODMzOUwzNS4zMzI1IDIwLjkzNjdMMzUuMzMyNCAyMC45MzY1QzM0Ljk0NDggMTkuNzc4NCAzMy42ODY2IDE5LjIwMDkgMzIuNTYxMiAxOS41NDI4TDMyLjU2MSAxOS41NDI5QzMxLjg4OTggMTkuNzQ2OSAzMS4zMzk4IDIwLjI1NjQgMzEuMTEyNCAyMC45MzY3TDMxLjExMjMgMjAuOTM3TDI3LjczOTcgMzEuMDE5MkgxNy4wODc5QzE1LjkwMyAzMS4wMTkyIDE0Ljg4ODkgMzEuOTU4IDE0Ljg4ODkgMzMuMTgxNEMxNC44ODg5IDMzLjg4MjYgMTUuMjMzNCAzNC41MzA2IDE1Ljc5NzkgMzQuOTMyNkwyNC4zODQ4IDQxLjA0ODhMMjAuNzc2MyA1MS44MzM5TDIwLjc3NjIgNTEuODM0QzIwLjM4MTEgNTMuMDE1NCAyMS4wODE1IDU0LjIyMDcgMjIuMjI0OCA1NC41Njg0QzIyLjkwOTIgNTQuNzc2NSAyMy42NjA3IDU0LjY1MDkgMjQuMjM3MiA1NC4yMjAyTDI0LjIzNzIgNTQuMjIwMUwzMy4wNjg3IDQ3LjYyMDNMMzMuMDY4OCA0Ny42MjAyQzMzLjE1NTUgNDcuNTU1NCAzMy4yODkyIDQ3LjU1NTQgMzMuMzc1OSA0Ny42MjAyTDMzLjM3NiA0Ny42MjAzTDQyLjIwNzUgNTQuMjIwMUw0Mi4yMDc2IDU0LjIyMDJDNDMuMTU3MyA1NC45Mjk3IDQ0LjUyOSA1NC43ODIyIDQ1LjI5MDMgNTMuODU2OEw0NS4yOTA1IDUzLjg1NjVDNDUuNzU0NCA1My4yOTIzIDQ1LjkwMjIgNTIuNTMzIDQ1LjY2ODUgNTEuODM0Wk0yOC41MjYzIDMxLjgxOTlMMzIuMDYwNyAyMS4yNTM5QzMyLjE4MDYgMjAuODk1MSAzMi40NzU2IDIwLjYxNCAzMi44NTE5IDIwLjQ5OTZDMzMuNDkzNSAyMC4zMDQ3IDM0LjE3OTUgMjAuNjQyMyAzNC4zODQxIDIxLjI1MzlMNDQuNzIwMSA1Mi4xNTEyQzQ0Ljg0MjggNTIuNTE3OSA0NC43NjcxIDUyLjkxODYgNDQuNTE4MSA1My4yMjE1QzQ0LjEwMjUgNTMuNzI2NiA0My4zMzYxIDUzLjgxNSA0Mi44MDYxIDUzLjQxOTFMMzMuOTc0NiA0Ni44MTkzQzMzLjUzMjkgNDYuNDg5MSAzMi45MTE4IDQ2LjQ4OTEgMzIuNDcwMSA0Ni44MTkzTDIzLjYzODYgNTMuNDE5MUMyMy4zMjEgNTMuNjU2NCAyMi45MDA1IDUzLjcyODYgMjIuNTE1OSA1My42MTE2QzIxLjg3NDIgNTMuNDE2NiAyMS41MjAxIDUyLjc2MjcgMjEuNzI0NiA1Mi4xNTEyTDI1LjUwNjMgNDAuODQ4N0wyNS41MTc0IDQwLjgxNTNDMjUuNDM0NSA0MC42MzYgMjUuMzA0NCA0MC40NzYxIDI1LjEzMzMgNDAuMzU0MkwxNi4zNzggMzQuMTE4QzE2LjA3MDUgMzMuODk5IDE1Ljg4ODkgMzMuNTUxMyAxNS44ODg5IDMzLjE4MTRDMTUuODg4OSAzMi41Mzk1IDE2LjQyNTYgMzIuMDE5MiAxNy4wODc5IDMyLjAxOTJIMjcuODU1MUMyOC4xMDA1IDMyLjAxOTIgMjguMzMyOCAzMS45NDY3IDI4LjUyNjMgMzEuODE5OVoiIGZpbGw9IiM1NjlEMUEiLz4KPGNpcmNsZSBjeD0iNTciIGN5PSIxNSIgcj0iMTQuNSIgc3Ryb2tlPSIjNTY5RDFBIi8+CjxwYXRoIGQ9Ik00OS43MTkyIDE4VjEyLjU2SDUwLjYxNTJWMThINDkuNzE5MlpNNTEuNjcxMiAxNi4wNzJINTAuMzY3MlYxNS4zNTJINTEuNjIzMkM1MS45OTY1IDE1LjM1MiA1Mi4yODQ1IDE1LjI1ODcgNTIuNDg3MiAxNS4wNzJDNTIuNjg5OCAxNC44ODUzIDUyLjc5MTIgMTQuNjM0NyA1Mi43OTEyIDE0LjMyQzUyLjc5MTIgMTQgNTIuNjg5OCAxMy43NDY3IDUyLjQ4NzIgMTMuNTZDNTIuMjg0NSAxMy4zNzMzIDUyLjAwNDUgMTMuMjggNTEuNjQ3MiAxMy4yOEg1MC4zNjcyVjEyLjU2SDUxLjY1NTJDNTIuMDgxOCAxMi41NiA1Mi40NDcyIDEyLjYzMiA1Mi43NTEyIDEyLjc3NkM1My4wNjA1IDEyLjkxNDcgNTMuMjk3OCAxMy4xMTQ3IDUzLjQ2MzIgMTMuMzc2QzUzLjYyODUgMTMuNjMyIDUzLjcxMTIgMTMuOTQ0IDUzLjcxMTIgMTQuMzEyQzUzLjcxMTIgMTQuODcyIDUzLjUyNDUgMTUuMzA2NyA1My4xNTEyIDE1LjYxNkM1Mi43ODMyIDE1LjkyIDUyLjI4OTggMTYuMDcyIDUxLjY3MTIgMTYuMDcyWk01NS4wMDIgMThWMTIuNTZINTUuODk4VjE4SDU1LjAwMlpNNTcuMTIyIDE1LjYzMkg1NS42NVYxNS4wOEg1Ny4wMDJDNTcuMzM4IDE1LjA4IDU3LjU5NCAxNSA1Ny43NyAxNC44NEM1Ny45NTEzIDE0LjY3NDcgNTguMDQyIDE0LjQ1MzMgNTguMDQyIDE0LjE3NkM1OC4wNDIgMTMuOTA0IDU3Ljk1MTMgMTMuNjg4IDU3Ljc3IDEzLjUyOEM1Ny41OTQgMTMuMzYyNyA1Ny4zNDMzIDEzLjI4IDU3LjAxOCAxMy4yOEg1NS42NVYxMi41Nkg1Ny4wNDJDNTcuNjI4NiAxMi41NiA1OC4wOTUzIDEyLjcwMTMgNTguNDQyIDEyLjk4NEM1OC43ODg2IDEzLjI2MTMgNTguOTYyIDEzLjY0MjcgNTguOTYyIDE0LjEyOEM1OC45NjIgMTQuNjE4NyA1OC43OTQgMTQuOTkyIDU4LjQ1OCAxNS4yNDhDNTguMTI3MyAxNS41MDQgNTcuNjgyIDE1LjYzMiA1Ny4xMjIgMTUuNjMyWk01OC4yNzQgMThMNTcuOTQ2IDE2LjU0NEM1Ny44OTggMTYuMzM2IDU3LjgzNCAxNi4xNzg3IDU3Ljc1NCAxNi4wNzJDNTcuNjc5MyAxNS45NjUzIDU3LjU3OCAxNS44OTMzIDU3LjQ1IDE1Ljg1NkM1Ny4zMjIgMTUuODE4NyA1Ny4xNTkzIDE1LjggNTYuOTYyIDE1LjhINTUuODAyVjE1LjIyNEg1Ny4wOUM1Ny40NTI2IDE1LjIyNCA1Ny43NDYgMTUuMjU4NyA1Ny45NyAxNS4zMjhDNTguMTk5MyAxNS4zOTIgNTguMzc4IDE1LjUwNjcgNTguNTA2IDE1LjY3MkM1OC42MzQgMTUuODM3MyA1OC43MzUzIDE2LjA2OTMgNTguODEgMTYuMzY4TDU5LjIxOCAxOEg1OC4yNzRaTTYyLjg2NSAxOC4xMDRDNjIuMzI2NCAxOC4xMDQgNjEuODU5NyAxNy45OTIgNjEuNDY1IDE3Ljc2OEM2MS4wNzU3IDE3LjUzODcgNjAuNzc0NCAxNy4yMTMzIDYwLjU2MSAxNi43OTJDNjAuMzUzIDE2LjM3MDcgNjAuMjQ5IDE1Ljg2OTMgNjAuMjQ5IDE1LjI4OEM2MC4yNDkgMTQuNzA2NyA2MC4zNTMgMTQuMjA1MyA2MC41NjEgMTMuNzg0QzYwLjc3NDQgMTMuMzU3MyA2MS4wNzU3IDEzLjAyOTMgNjEuNDY1IDEyLjhDNjEuODU5NyAxMi41NzA3IDYyLjMyNjQgMTIuNDU2IDYyLjg2NSAxMi40NTZDNjMuMzk4NCAxMi40NTYgNjMuODU5NyAxMi41NzA3IDY0LjI0OSAxMi44QzY0LjY0MzcgMTMuMDI5MyA2NC45NDUgMTMuMzU3MyA2NS4xNTMgMTMuNzg0QzY1LjM2NjQgMTQuMjA1MyA2NS40NzMgMTQuNzA2NyA2NS40NzMgMTUuMjg4QzY1LjQ3MyAxNS44NjkzIDY1LjM2NjQgMTYuMzcwNyA2NS4xNTMgMTYuNzkyQzY0Ljk0NSAxNy4yMTMzIDY0LjY0MzcgMTcuNTM4NyA2NC4yNDkgMTcuNzY4QzYzLjg1OTcgMTcuOTkyIDYzLjM5ODQgMTguMTA0IDYyLjg2NSAxOC4xMDRaTTYyLjg2NSAxNy4zNTJDNjMuMjE3IDE3LjM1MiA2My41MTg0IDE3LjI2OTMgNjMuNzY5IDE3LjEwNEM2NC4wMjUgMTYuOTMzMyA2NC4yMTk3IDE2LjY5NiA2NC4zNTMgMTYuMzkyQzY0LjQ5MTcgMTYuMDgyNyA2NC41NjEgMTUuNzE0NyA2NC41NjEgMTUuMjg4QzY0LjU2MSAxNC44NTYgNjQuNDkxNyAxNC40ODUzIDY0LjM1MyAxNC4xNzZDNjQuMjE5NyAxMy44NjY3IDY0LjAyNSAxMy42MjkzIDYzLjc2OSAxMy40NjRDNjMuNTE4NCAxMy4yOTMzIDYzLjIxNyAxMy4yMDggNjIuODY1IDEzLjIwOEM2Mi41MDc3IDEzLjIwOCA2Mi4yMDEgMTMuMjkzMyA2MS45NDUgMTMuNDY0QzYxLjY5NDQgMTMuNjI5MyA2MS40OTk3IDEzLjg2NjcgNjEuMzYxIDE0LjE3NkM2MS4yMjc3IDE0LjQ4NTMgNjEuMTYxIDE0Ljg1NiA2MS4xNjEgMTUuMjg4QzYxLjE2MSAxNS43MTQ3IDYxLjIyNzcgMTYuMDgyNyA2MS4zNjEgMTYuMzkyQzYxLjQ5OTcgMTYuNjk2IDYxLjY5NDQgMTYuOTMzMyA2MS45NDUgMTcuMTA0QzYyLjIwMSAxNy4yNjkzIDYyLjUwNzcgMTcuMzUyIDYyLjg2NSAxNy4zNTJaIiBmaWxsPSIjNTY5RDFBIi8+Cjwvc3ZnPgo=';
$title = esc_html__( 'Treweler Pro', 'treweler' );
$description = $description = twerGetGoToProMessage();
$link = [
  'title' => esc_html__( 'Upgrade Now', 'treweler' ),
  'url'   => esc_url( 'https://treweler.com/' )
];
?>
<div class="twer-gotopro-blank-tab"></div>
<div class="twer-gotopro twer-gotopro--for-tab">
    <div class="twer-gotopro__message">
        <div class="twer-gotopro__message__icon"><img src="<?php printf('%s',  $icon); ?>" alt=""></div>
        <div class="twer-gotopro__message__title"><?php printf('%s',  $title); ?></div>
        <div class="twer-gotopro__message__description"><p><?php printf('%s',  $description); ?></p></div>
        <a href="<?php printf('%s',  $link['url']); ?>" class="twer-gotopro__message__link" title="<?php printf('%s',  $link['title']); ?>"><?php printf('%s',  $link['title']); ?></a>
    </div>
</div>
<?php
$goToProMessage = ob_get_clean();
?>
<div class="twer-root">
    <div class="twer-settings">
        <div class="twer-settings__body">
            <div class="container-fluid p-0">
                <div class="row">
                    <div style="padding-left: 15px;" class="col-md-3 col-lg-3 col-xl-2 pr-md-0">
                        <nav class="twer-tabs">
                            <div class="nav nav-tabs" id="twer-nav-tab" role="tablist">
                                <a class="nav-item nav-link active" id="twer-nav-route-style-tab" data-toggle="tab"
                                   href="#twer-nav-route-style" role="tab" aria-controls="twer-nav-route-style"
                                   aria-selected="true"><?php echo esc_html__( 'Styles', 'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-route-gpx-tab" data-toggle="tab"
                                   href="#twer-nav-route-gpx" role="tab" aria-controls="twer-nav-route-gpx"
                                   aria-selected="true"><?php echo esc_html__( 'Import GPX', 'treweler' ); ?></a>
                            </div>
                        </nav>
                    </div>
                    <div style="position: relative; padding-right: 15px;" class="col-md-9 col-lg-9 col-xl-10 pl-md-0">
                        <div class="tab-content" id="twer-Nav-tabContent">

                            <!-- Styles -->
                            <div class="tab-pane tab-style fade show active" id="twer-nav-route-style" role="tabpanel"
                                 aria-labelledby="twer-nav-popup-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-3">
                                        <tbody>
                                        <tr class="twer-tr-route-styles">
                                            <th class="th-treweler-popup-heading">
                                                <label for="treweler-popup-heading"><?php echo esc_html__( "Route line color",
														'treweler' ); ?></label>
                                            </th>
                                            <td>
                                                <div class="twer-color-picker-wrap">
                                                    <div class="clr-picker">
                                                        <span class="color-holder"
                                                              style="background-color:<?php echo esc_attr( $route_color ); ?>;"></span>
                                                        <input type="button" id="color-picker-btn"
                                                               value="<?php echo esc_attr__( 'Select Color',
															       'treweler' ); ?>">
                                                    </div>
                                                    <div class="color-picker"
                                                         acp-color="<?php echo esc_attr( $route_color ); ?>"
                                                         acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                         default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                         acp-show-rgb="no"
                                                         acp-show-hsl="no"
                                                         acp-palette-editable>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="twer-tr-route-styles">
                                            <th class="th-treweler-popup-heading">
                                                <label for="treweler-popup-heading"><?php echo esc_html__( "Route Line Width",
														'treweler' ); ?></label>
                                            </th>
                                            <td>
                                                <div class="twer-form-group twer-form-group--text twer-form-group--small twer-form-group--append width-130">
                                                    <input type="text" name="_treweler_route_line_width"
                                                           id="route_line_width" class="large-text"
                                                           value="<?php echo esc_attr( $routeLineWidth ); ?>"
                                                           placeholder="3">
                                                    <div class="twer-form-group-append"><span
                                                                class="twer-form-group-append__text">px</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr class="twer-tr-route-styles">
                                            <th class="th-treweler-popup-heading">
                                                <label for="treweler-popup-heading">
													<?php echo esc_html__( "Route line opacity", 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="twer-text-fields">
                                                    <input type="text" name="_treweler_route_line_opacity"
                                                           id="route_line_opacity" class="large-text width-130"
                                                           value="<?php echo esc_attr( $routeLineOpacity ); ?>" placeholder="1">
                                                    <a href="#" class="twer-help-tooltip" data-toggle="tooltip"
                                                       title="<?php echo esc_html__( 'Value between 0 and 1 (Example 0.8)',
														   'treweler' ); ?>">
                                                        <span class="dashicons dashicons-editor-help"></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>


                                        <tr class="twer-tr-route-styles">
                                            <th class="th-treweler-popup-heading">
                                                <label for="treweler-popup-heading">
													<?php echo esc_html__( "Dash and gap", 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="twer-text-fields" style="width: 290px">
                                                    <input type="text" name="_treweler_route_line_dash"
                                                           id="route_line_dash" class="half-text alignleft width-130"
                                                           value="<?php echo esc_attr( $routeLineDash ); ?>"
                                                           placeholder="<?php echo esc_attr__( '1',
														       'treweler' ); ?>">
                                                    <input type="text" name="_treweler_route_line_gap"
                                                           id="route_line_gap" class="half-text alignright width-130"
                                                           value="<?php echo esc_attr( $routeLineGap ); ?>"
                                                           placeholder="<?php echo esc_attr__( '0', 'treweler' ); ?>">
                                                </div>
                                            </td>
                                        </tr>


                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <!-- End of Styles -->


                            <!-- GPX -->
                            <div class="tab-pane fade" id="twer-nav-route-gpx" role="tabpanel" aria-labelledby="twer-nav-popup-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <!-- End of GPX -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

