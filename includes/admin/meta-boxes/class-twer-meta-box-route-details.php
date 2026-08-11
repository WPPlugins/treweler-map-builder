<?php
/**
 * Route Details
 * Display the route settings details meta box.
 *
 * @author      Aisconverse
 * @category    Admin
 * @package     Treweler/Admin/Meta Boxes
 * @version     1.15.3
 */


if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( class_exists( 'TWER_Meta_Box_Route_Details', false ) ) {
  return;
}

if ( ! class_exists( 'TWER_Meta_Boxes', false ) ) {
  include_once TWER_ABSPATH . 'includes/admin/meta-boxes/abstract-class-twer-meta-boxes.php';
}

/**
 * TWER_Meta_Box_Route_Details Class.
 */
class TWER_Meta_Box_Route_Details extends TWER_Meta_Boxes {

  protected $metabox = 'twer-route';

  protected function setNestedTabs() {
    $this->nestedTabs['styles'] = apply_filters( 'twer_route_nested_tabs', [
      'rootTab' => 'styles',
      'tabs'    => [
        'route-default-styles' => [ 'title' => esc_html__( 'Default', 'treweler' ), 'class' => '' ],
        'route-hover-styles'   => [ 'title' => esc_html__( 'Hover', 'treweler' ), 'class' => '' ]
      ]
    ] );
  }


  protected function setNestedFields() {
    $fields_groups = apply_filters( 'twer_route_nested_fields', [
      'route-default-styles' => $this->get_route_default_styles(),
      'route-hover-styles'   => $this->get_route_hover_styles(),
    ] );

    $all_fields = [];
    if ( $fields_groups ) {
      foreach ( $fields_groups as $tab => $field_group ) {
        $all_fields = array_merge( $all_fields, $this->tabs_mapping( $field_group, $tab ) );
      }
    }

    $this->nestedFields = $all_fields;
  }

  public function get_route_hover_styles(): array {
    return [
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Enable Hover Style', 'treweler' ),
        'group' => [
          [
            'type'        => 'checkbox',
            'name'        => 'hover_enable',
            'checked'     => false,
            'group_class' => 'form-group col-auto',
          ],
        ]
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Line Color', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'new-colorpicker',
            'name'        => 'hover_color',
            'value'       => '#438EE4',
            'atts'        => [ 'data-twer-has-opacity="no"' ],
            'group_class' => 'form-group col-auto'
          ],
        ]
      ],


      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Line Width', 'treweler' ),
        'group' => [
          [
            'type'        => 'number',
            'name'        => 'hover_line_width',
            'atts'        => [ 'min="0"', 'step="1"' ],
            'placeholder' => '3',
            'group_class' => [ 'col-130' ],
            'append'      => 'px',
            'value'       => ''
          ],
        ]
      ],

      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Line Opacity', 'treweler' ),
        'group' => [
          [
            'type'        => 'number',
            'name'        => 'hover_line_opacity',
            'group_class' => 'form-group d-flex align-items-center flex-nowrap col col-165',
            'atts'        => [ 'min="0"', 'step="0.1"', 'max="1"' ],
            'placeholder' => '1',
            'value'       => '',
            'help'        => esc_html__( 'Value between 0 and 1 (Example 0.8)', 'treweler' )
          ],
        ]
      ],




      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Border Color', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'new-colorpicker',
            'name'        => 'hover_border_color',
            'value'       => '#ffffff',
            'group_class' => 'form-group col-auto',
            'atts'        => [ 'data-twer-has-opacity="yes"' ],
          ],
        ]
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Border Width', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'number',
            'name'        => 'hover_border_width',
            'atts'        => [ 'min="0"', 'step="1"' ],
            'placeholder' => '0',
            'group_class' => [ 'col-130' ],
            'append'      => 'px',
            'value'       => ''
          ],
        ]
      ],
    ];
  }

  protected function set_tabs() {
    $import_tab = esc_html__( 'Import GPX', 'treweler' );
    $actions_tab = esc_html__( 'Actions', 'treweler' );
    if ( TWER_IS_FREE ) {
      $import_tab = [
        'title' => $import_tab,
        'class' => 'twer-is-pro-field',
      ];
      $actions_tab = [
        'title' => $actions_tab,
        'class' => 'twer-is-pro-field',
      ];
    }

    $this->tabs = apply_filters( 'twer_route_tabs', [
      'styles'  => esc_html__( 'Styles', 'treweler' ),
      'import'  => $import_tab,
      'actions' => $actions_tab,
    ] );
  }

  protected function set_fields() {
    $fields_groups = apply_filters( 'twer_route_fields', [
      'styles'  => $this->get_dummy_fields(),
      'import'  => TWER_IS_FREE ? $this->get_import_pro_notice_fields() : $this->get_import_fields(),
      'actions' => TWER_IS_FREE ? $this->get_actions_pro_notice_fields() : $this->get_actions_fields(),
    ] );

    $all_fields = [];
    if ( $fields_groups ) {
      foreach ( $fields_groups as $tab => $field_group ) {
        $all_fields = array_merge( $all_fields, $this->tabs_mapping( $field_group, $tab ) );
      }
    }

    $this->fields = $all_fields;
  }

  public function get_actions_fields(): array {
    global $post;
    $post_id = isset( $post->ID ) ? $post->ID : 0;
    $route = get_post_meta( $post_id, '_treweler_route', true );
    $trigger_marker_click_id = $route['marker'] ?? 0;
    $options = [
      '' => __( 'Select Marker', 'treweler' )
    ];
    $selected = '';
    if ( ! empty( $trigger_marker_click_id ) ) {
      $options[ $trigger_marker_click_id ] = get_the_title( $trigger_marker_click_id );
      $selected = $trigger_marker_click_id;
    }

    return [
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Trigger Marker On Click', 'treweler' ),
        'group' => [
          [
            'type'        => 'select',
            'name'        => 'marker',
            'class'       => [ 'js-twer-markers-select' ],
            'atts'        => [ 'data-placeholder', __( 'Select Marker', 'treweler' ) ],
            'options'     => $options,
            'selected'    => $selected,
          ],
        ]
      ],
        [
                'type'  => 'group',
                'name'  => 'route',
                'label' => esc_html__( 'Trigger in Tour', 'treweler' ),
                'group' => [
                        [
                                'type'        => 'checkbox',
                                'name'        => 'enable_tour_trigger',
                                'checked'     => false,
                                'group_class' => 'form-group col-auto',
                        ],
                ],
        ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Auto Zoom to Route', 'treweler' ),
        'group' => [
          [
            'type'        => 'checkbox',
            'name'        => 'enable_click_fit_bounds',
            'checked'     => false,
            'group_class' => 'form-group col-auto',
          ],
        ]
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Enable GPX Download', 'treweler' ),
        'row_class'   => 'twer-tr-toggle twer-row js-twer-row',
        'group' => [
          [
            'type'        => 'checkbox',
            'name'        => 'enable_gpx_download',
            'checked'     => false,
            'class_input' => 'js-twer-toggle-element',
            'id'          => 'js-route-enable-gpx-download',
            'group_class' => 'form-group col-auto',
          ],
        ],
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Download Button Position', 'treweler' ),
        'group' => [
          [
            'type'        => 'select',
            'name'        => 'gpx_download_btn_position',
            'options'     => [
              'top-left'     => esc_html__( 'Top Left', 'treweler' ),
              'top'    => esc_html__( 'Top Center', 'treweler' ),
              'top-right'    => esc_html__( 'Top Right', 'treweler' ),
              'bottom-left'  => esc_html__( 'Bottom Left', 'treweler' ),
              'bottom'       => esc_html__( 'Bottom Center', 'treweler' ),
              'bottom-right' => esc_html__( 'Bottom Right', 'treweler' ),
            ],
            'selected'    => 'top-left',
          ],
        ],
        'toggle-row'  => [ 'related' => 'js-route-enable-gpx-download', 'value' => true ]
      ],
    ];
  }

  public function get_dummy_fields(): array {
    return [
      [
        'type'        => 'checkbox',
        'name'        => 'fake_field',
        'group_class' => 'form-group col-auto',
        'row_class'   => 'd-none',
        'label'       => esc_html__( 'Some Fake Field', 'treweler' ),
        'checked'     => false
      ],
    ];
  }

  public function get_route_default_styles(): array {
    $post_id = get_the_ID();
    $cust = get_post_meta( $post_id );

    $routeLineWidth = ( isset( $cust["_treweler_route_line_width"] ) && trim( $cust["_treweler_route_line_width"][0] ) != "" ) ? $cust["_treweler_route_line_width"][0] : 3;
    $routeLineOpacity = ( isset( $cust["_treweler_route_line_opacity"] ) && trim( $cust["_treweler_route_line_opacity"][0] ) != "" ) ? $cust["_treweler_route_line_opacity"][0] : 1;
    $routeLineDash = ( isset( $cust["_treweler_route_line_dash"] ) && trim( $cust["_treweler_route_line_dash"][0] ) != "" ) ? $cust["_treweler_route_line_dash"][0] : '';
    $routeLineGap = ( isset( $cust["_treweler_route_line_gap"] ) && trim( $cust["_treweler_route_line_gap"][0] ) != "" ) ? $cust["_treweler_route_line_gap"][0] : '';

    $route_latlng = isset( $cust["_treweler_route_map_latlng"] ) ? $cust["_treweler_route_map_latlng"][0] : '{0.1,0.1}';
    $route_zoom = isset( $cust["_treweler_route_map_zoom"] ) ? $cust["_treweler_route_map_zoom"][0] : 0;
    $route_color = isset( $cust["_treweler_route_line_color"] ) ? $cust["_treweler_route_line_color"][0] : '#438EE4';
    $route_coords = isset( $cust["_treweler_route_line_coords"] ) ? $cust["_treweler_route_line_coords"][0] : '';
    $route_gpx = isset( $cust["_treweler_route_gpx_file"] ) ? $cust["_treweler_route_gpx_file"][0] : '';
    $route_gpx_name = isset( $cust["_treweler_route_gpx_file_name"] ) ? $cust["_treweler_route_gpx_file_name"][0] : '';

    ob_start();
    ?>

      <input type="hidden" name="_treweler_route_line_color" id="routeColor" value="<?php echo esc_attr( $route_color ); ?>"/>
      <input type="hidden" name="_treweler_route_map_zoom" id="setZoom" value="<?php echo esc_attr( $route_zoom ); ?>"/>
      <input type="hidden" name="_treweler_route_map_latlng" id="latlng" value="<?php echo esc_attr( $route_latlng ); ?>"/>
      <input type="hidden" name="_treweler_route_line_coords" id="routeCoords" value="<?php echo esc_attr( $route_coords ); ?>"/>
      <input type="hidden" name="_treweler_route_gpx_file" id="routeGPXFile" value="<?php echo esc_attr( $route_gpx ); ?>"/>
      <input type="hidden" name="_treweler_route_gpx_file_name" id="routeGPXFileName" value="<?php echo esc_attr( $route_gpx_name ); ?>"/>
    <?php
    $html = ob_get_clean();


    ob_start();

    ?>
      <div class="form-row align-items-stretch">
          <div class="form-group col col-130">
              <input type="number" name="_treweler_route_line_dash" id="route_line_dash" class="form-control form-control-sm" value="<?php echo esc_attr( $routeLineDash ); ?>" placeholder="1" min="0" step="1">
          </div>
          <div class="form-group col col-130">
              <input type="number" name="_treweler_route_line_gap" id="route_line_gap" class="form-control form-control-sm" value="<?php echo esc_attr( $routeLineGap ); ?>" placeholder="0" min="0" step="1">
          </div>
      </div>

    <?php

    $dash_gap = ob_get_clean();


    return [
      [
        'type'      => 'html',
        'row_class' => 'twer-row js-twer-row d-none',
        'name'      => 'route_html',
        'value'     => $html
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Line Color', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'new-colorpicker',
            'name'        => 'color',
            'value'       => $route_color,
            'atts'        => [ 'data-twer-has-opacity="no"' ],
            'group_class' => 'form-group col-auto'
          ],
        ]
      ],
      [
        'type'        => 'number',
        'label'       => esc_html__( 'Route Line Width', 'treweler' ),
        'name'        => 'route_line_width',
        'atts'        => [ 'min="0"', 'step="1"' ],
        'placeholder' => '3',
        'id'          => 'route_line_width',
        'group_class' => [ 'col-130' ],
        'append'      => 'px',
        'value'       => ''
      ],
      [
        'type'        => 'number',
        'name'        => 'route_line_opacity',
        'group_class' => 'form-group d-flex align-items-center flex-nowrap col col-165',
        'atts'        => [ 'min="0"', 'step="0.1"', 'max="1"' ],
        'placeholder' => '1',
        'id'          => 'route_line_opacity',
        'label'       => esc_html__( 'Route Line Opacity', 'treweler' ),
        'value'       => '',
        'help'        => esc_html__( 'Value between 0 and 1 (Example 0.8)', 'treweler' )
      ],
      [
        'type'        => 'html',
        'name'        => 'route_line',
        'group_class' => 'col-12',
        'label'       => esc_html__( 'Dash & Gap', 'treweler' ),
        'value'       => $dash_gap
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Border Color', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'new-colorpicker',
            'name'        => 'border_color',
            'value'       => '#ffffff',
            'group_class' => 'form-group col-auto',
            'atts'        => [ 'data-twer-has-opacity="yes"' ],
          ],
        ]
      ],
      [
        'type'  => 'group',
        'name'  => 'route',
        'label' => esc_html__( 'Route Border Width', 'treweler-geojson-addon' ),
        'group' => [
          [
            'type'        => 'number',
            'name'        => 'border_width',
            'atts'        => [ 'min="0"', 'step="1"' ],
            'placeholder' => '0',
            'group_class' => [ 'col-130' ],
            'append'      => 'px',
            'value'       => ''
          ],
        ]
      ],

    ];
  }


  public function get_import_fields(): array {


    ob_start();

    ?>
      <div class="twer-form-group">
          <div class="twer-gpx-upload-panel" id="js-twer-gpx-upload-panel">
              <div class="hide-if-no-js" id="js-twer-attach-container" style="display: none">
                  <button type="button" class="twer-attach__add-file"
                          id="js-twer-attach__add-file" style="display: none">
                      <a href="#add" id="js-twer-gpx-upload">
                        <?php echo esc_html__( 'Select File',
                          'treweler' ); ?>
                      </a>
                  </button>
              </div>

              <div class="twer-attach__actions js-twer-attach-actions"
                   style="display: none;" id="js-twer-attach-actions">
                  <button type="button" class="button js-twer-attach-remove"
                          id="js-twer-attach-remove">
                    <?php echo esc_html__( "Remove", 'treweler' ); ?>
                  </button>
                  <button type="button" class="button js-twer-attach-add"
                          id="js-twer-attach-change">
                    <?php echo esc_html__( "Change File", 'treweler' ); ?>
                  </button>
              </div>
          </div>
      </div>
      <div class="trew-error-message" id="gpxErrorMessage" style="display: none">
        <?php echo esc_html__( "This type of GPX file is not supported.", 'treweler' ); ?>
      </div>
    <?php

    $uploader = ob_get_clean();

    return [
      [
        'type'  => 'html',
        'name'  => 'route_gpx_file_html',
        'label' => esc_html__( 'GPX File', 'treweler' ),
        'value' => $uploader,
      ],
    ];
  }

  public function get_import_pro_notice_fields(): array {
    ob_start();
    twerGoToProNotice();
    $notice = ob_get_clean();

    return [
      [
        'type'      => 'message',
        'name'      => 'route_gpx_pro_notice',
        'row_class' => 'twer-row js-twer-row',
        'value'     => $notice,
      ],
    ];
  }

  public function get_actions_pro_notice_fields(): array {
    ob_start();
    twerGoToProNotice();
    $notice = ob_get_clean();

    return [
      [
        'type'      => 'message',
        'name'      => 'route_actions_pro_notice',
        'row_class' => 'twer-row js-twer-row',
        'value'     => $notice,
      ],
    ];
  }


}
