<?php
/**
 * Marker details meta box.
 *
 * @package Treweler/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

$post_id = isset( $post->ID ) ? $post->ID : '';
$prefix = '_treweler_';
$meta_data = twer_get_data( $post_id );


$custom_color = get_option( 'treweler_mapbox_colorpicker_custom_color' );
$defaultColors = '#F44336|#EC407A|#E046C6|#B94AEF|#8559FF|#317DFC|#426D7E|#027F71|#008A43|#238C28|#4B7715|#756B11|#C06018|#9B5A45|#505050|#00B0F6|#00C5AF|#00BC5B|#18AF1F|#5DA900|#A19100|#FF7814|#FF5D28|#FFFFFF|#000000|';

$fields_marker_styles = [
  [
    'type'  => 'select',
    'name'  => $prefix . 'marker_style',
    'id'    => 'marker_style',
    'label' => esc_html__( 'Style', 'treweler' ),
    'value' => [
      [
        'label'    => esc_html__( 'Point', 'treweler' ),
        'selected' => in_array( 'default', isset( $meta_data->marker_style ) ? (array) $meta_data->marker_style : [ 'default' ] ),
        'value'    => 'default'
      ],
      [
        'label'    => esc_html__( 'Dot', 'treweler' ),
        'selected' => in_array( 'dot-default', isset( $meta_data->marker_style ) ? (array) $meta_data->marker_style : [] ),
        'value'    => 'dot-default'
      ],
      [
        'label'    => esc_html__( 'Balloon', 'treweler' ),
        'selected' => in_array( 'balloon-default', isset( $meta_data->marker_style ) ? (array) $meta_data->marker_style : [] ),
        'value'    => 'balloon-default'
      ],
      [
        'label'    => esc_html__( 'Triangle', 'treweler' ),
        'selected' => in_array( 'triangle-default', isset( $meta_data->marker_style ) ? (array) $meta_data->marker_style : [] ),
        'value'    => 'triangle-default'
      ],
      [
        'label'    => esc_html__( 'Custom Marker', 'treweler' ),
        'selected' => in_array( 'custom', isset( $meta_data->marker_style ) ? (array) $meta_data->marker_style : [] ),
        'value'    => 'custom'
      ],
    ]
  ],
  [
    'type'       => 'checkbox',
    'name'       => $prefix . 'picker',
    'label'      => esc_html__( 'Show Icon', 'treweler' ),
    'value'      => [
      [
        'label'   => '',
        'checked' => in_array( 'picker',
          isset( $meta_data->picker ) ? (array) $meta_data->picker : [] ),
        'value'   => 'picker'
      ]
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'balloon-default' ] ]
  ],
  [
    'type'       => 'picker',
    'name'       => $prefix . 'balloon_icon_picker',
    'label'      => esc_html__( 'Select Icon', 'treweler' ),
    'value'      => isset( $meta_data->balloon_icon_picker ) ? $meta_data->balloon_icon_picker : '',
    'toggle-row' => [ 'related' => 'treweler-picker', 'value' => true ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'balloon_icon_settings',
    'label'      => esc_html__( 'Icon', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'balloon_icon_color',
        'id'    => 'balloon_icon_color',
        'label' => esc_html__( 'Icon', 'treweler' ),
        'value' => isset( $meta_data->balloon_icon_color ) ? $meta_data->balloon_icon_color : '#ffffff',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'balloon_icon_size',
        'placeholder' => '15',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-balloon-icon-size',
        'label'       => esc_html__( 'Icon Size', 'treweler' ),
        'value'       => isset( $meta_data->balloon_icon_size ) ? $meta_data->balloon_icon_size : ''
      ],
    ],
    'toggle-row' => [ 'related' => 'treweler-picker', 'value' => true ]
  ],
  [
    'type'       => 'checkbox',
    'name'       => $prefix . 'picker_dot',
    'label'      => esc_html__( 'Show Icon', 'treweler' ),
    'value'      => [
      [
        'label'   => '',
        'checked' => in_array( 'picker_dot',
          isset( $meta_data->picker_dot ) ? (array) $meta_data->picker_dot : [] ),
        'value'   => 'picker_dot'
      ]
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'dot-default' ] ]
  ],
  [
    'type'       => 'picker',
    'name'       => $prefix . 'dot_icon_picker',
    'label'      => esc_html__( 'Select Icon', 'treweler' ),
    'value'      => isset( $meta_data->dot_icon_picker ) ? $meta_data->dot_icon_picker : '',
    'toggle-row' => [ 'related' => 'treweler-picker-dot', 'value' => true ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'dot_icon_settings',
    'label'      => esc_html__( 'Icon', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'dot_icon_color',
        'id'    => 'dot_icon_color',
        'label' => esc_html__( 'Icon', 'treweler' ),
        'value' => isset( $meta_data->dot_icon_color ) ? $meta_data->dot_icon_color : '#ffffff',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'dot_icon_size',
        'placeholder' => '15',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-dot-icon-size',
        'label'       => esc_html__( 'Icon Size', 'treweler' ),
        'value'       => isset( $meta_data->dot_icon_size ) ? $meta_data->dot_icon_size : ''
      ],
    ],
    'toggle-row' => [ 'related' => 'treweler-picker-dot', 'value' => true ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'balloon_marker_colors',
    'label'      => esc_html__( 'Marker', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'marker_color_balloon',
        'id'    => 'marker_color_balloon',
        'label' => esc_html__( 'Marker Color', 'treweler' ),
        'value' => isset( $meta_data->marker_color_balloon ) ? $meta_data->marker_color_balloon : '#4b7715',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_size_balloon',
        'placeholder' => '18',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-marker-size-balloon',
        'label'       => esc_html__( 'Marker Size', 'treweler' ),
        'value'       => isset( $meta_data->marker_size_balloon ) ? $meta_data->marker_size_balloon : '',
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'balloon-default' ] ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'balloon_marker_border_colors',
    'label'      => esc_html__( 'Border', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'marker_border_color_balloon',
        'id'    => 'marker_border_color_balloon',
        'label' => esc_html__( 'Border Color', 'treweler' ),
        'value' => isset( $meta_data->marker_border_color_balloon ) ? $meta_data->marker_border_color_balloon : '#4b7715',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_border_width_balloon',
        'placeholder' => '4',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-marker-border-width-balloon',
        'label'       => esc_html__( 'Border Width', 'treweler' ),
        'value'       => isset( $meta_data->marker_border_width_balloon ) ? $meta_data->marker_border_width_balloon : '',
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'balloon-default' ] ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'balloon_marker_dot_colors',
    'label'      => esc_html__( 'Dot', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'marker_dot_color',
        'id'    => 'marker_dot_color',
        'label' => esc_html__( 'Dot Color', 'treweler' ),
        'value' => isset( $meta_data->marker_dot_color ) ? $meta_data->marker_dot_color : '#ffffff',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_dot_size',
        'placeholder' => '8',
        'postfix'     => 'px',
        'id'          => 'treweler-marker-dot-size',
        'size'        => 'small',
        'label'       => esc_html__( 'Dot size', 'treweler' ),
        'value'       => isset( $meta_data->marker_dot_size ) ? $meta_data->marker_dot_size : ''
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'balloon-default' ] ]
  ],
  [
    'type'       => 'colorpicker_default',
    'name'       => $prefix . 'marker_color',
    'id'         => 'markerColor',
    'label'      => esc_html__( 'Marker Color', 'treweler' ),
    'value'      => isset( $meta_data->marker_color ) ? $meta_data->marker_color : '#4b7715',
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'default' ], 'show' => true ]
  ],
  [
    'type'       => 'colorpicker',
    'name'       => $prefix . 'marker_halo_color',
    'id'         => 'marker_halo_color',
    'label'      => esc_html__( 'Halo Color', 'treweler' ),
    'value'      => isset( $meta_data->marker_halo_color ) ? $meta_data->marker_halo_color : '#ffffff',
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'default' ], 'show' => true ]
  ],
  [
    'type'        => 'text',
    'name'        => $prefix . 'marker_halo_opacity',
    'placeholder' => '0.5',
    'size'        => 'small',
    'label'       => esc_html__( 'Halo Opacity', 'treweler' ),
    'value'       => isset( $meta_data->marker_halo_opacity ) ? $meta_data->marker_halo_opacity : '',
    'help'        => esc_html__( 'The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent.',
      'treweler' ),
    'toggle-row'  => [ 'related' => 'marker_style', 'value' => [ 'default' ], 'show' => true ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'dot_marker_settings',
    'label'      => esc_html__( 'Marker', 'treweler' ),
    'value'      => [

      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'marker_dotcenter_color',
        'id'    => 'marker_dotcenter_color',
        'label' => esc_html__( 'Marker', 'treweler' ),
        'value' => isset( $meta_data->marker_dotcenter_color ) ? $meta_data->marker_dotcenter_color : '#4b7715',

      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_size',
        'placeholder' => '12',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-marker-size',
        'label'       => esc_html__( 'Marker Size', 'treweler' ),
        'value'       => isset( $meta_data->marker_size ) ? $meta_data->marker_size : '',

      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'dot-default' ] ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'dot_border_settings',
    'label'      => esc_html__( 'Border', 'treweler' ),
    'value'      => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'marker_border_color',
        'id'    => 'marker_border_color',
        'label' => esc_html__( 'Border Color', 'treweler' ),
        'value' => isset( $meta_data->marker_border_color ) ? $meta_data->marker_border_color : '#ffffff',
      ],
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_border_width',
        'placeholder' => '0',
        'postfix'     => 'px',
        'size'        => 'small',
        'id'          => 'treweler-marker-border-width',
        'label'       => esc_html__( 'Border Width', 'treweler' ),
        'value'       => isset( $meta_data->marker_border_width ) ? $meta_data->marker_border_width : '',
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'dot-default' ] ]
  ],
  [
    'type'       => 'group_simple',
    'name'       => $prefix . 'marker_corner_radius_group',
    'label'      => esc_html__( 'Corner Radius', 'treweler' ),
    'value'      => [
      [
        'type'        => 'text',
        'name'        => $prefix . 'marker_corner_radius',
        'placeholder' => '50',
        'size'        => 'small',

        'label' => esc_html__( 'Corner Radius', 'treweler' ),
        'value' => isset( $meta_data->marker_corner_radius ) ? $meta_data->marker_corner_radius : '',
      ],
      [
        'type' => 'select',
        'name' => $prefix . 'marker_corner_radius_units',

        'label' => esc_html__( 'Style', 'treweler' ),
        'value' => [
          [
            'label'    => esc_html__( '%', 'treweler' ),
            'selected' => in_array( '%', isset( $meta_data->marker_corner_radius_units ) ? (array) $meta_data->marker_corner_radius_units : [ '%' ] ),
            'value'    => '%'
          ],
          [
            'label'    => esc_html__( 'px', 'treweler' ),
            'selected' => in_array( 'px', isset( $meta_data->marker_corner_radius_units ) ? (array) $meta_data->marker_corner_radius_units : [] ),
            'value'    => 'px'
          ],
        ]
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'dot-default' ] ]
  ],
  [
    'type'       => 'colorpicker',
    'name'       => $prefix . 'marker_color_triangle',
    'id'         => 'marker_color_triangle',
    'label'      => esc_html__( 'Marker Color', 'treweler' ),
    'value'      => isset( $meta_data->marker_color_triangle ) ? $meta_data->marker_color_triangle : '#4b7715',
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'triangle-default' ] ]
  ],
  [
    'type'        => 'text',
    'name'        => $prefix . 'marker_width_triangle',
    'placeholder' => '12',
    'postfix'     => 'px',
    'size'        => 'small',
    'label'       => esc_html__( 'Marker Width', 'treweler' ),
    'value'       => isset( $meta_data->marker_width_triangle ) ? $meta_data->marker_width_triangle : '',
    'toggle-row'  => [ 'related' => 'marker_style', 'value' => [ 'triangle-default' ] ]
  ],
  [
    'type'        => 'text',
    'name'        => $prefix . 'marker_height_triangle',
    'placeholder' => '10',
    'postfix'     => 'px',
    'size'        => 'small',
    'label'       => esc_html__( 'Marker Height', 'treweler' ),
    'value'       => isset( $meta_data->marker_height_triangle ) ? $meta_data->marker_height_triangle : '',
    'toggle-row'  => [ 'related' => 'marker_style', 'value' => [ 'triangle-default' ] ]
  ],
  [
    'type'       => 'image_custom',
    'isPro' => true,
    'name'       => $prefix . 'thumbnail_id',
    'id'         => 'thumbnail_id',
    'label'      => esc_html__( 'Custom Marker', 'treweler' ),
    'value'      => isset( $meta_data->thumbnail_id ) ? $meta_data->thumbnail_id : '',
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'custom' ] ]
  ],
  [
    'type'       => 'select',
    'name'       => $prefix . 'marker_position',
    'id'         => 'marker_position',
    'label'      => esc_html__( 'Position', 'treweler' ),
    'value'      => [
      [
        'label'    => esc_html__( 'Center', 'treweler' ),
        'selected' => in_array( 'center', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [ 'center' ] ),
        'value'    => 'center'
      ],
      [
        'label'    => esc_html__( 'Top', 'treweler' ),
        'selected' => in_array( 'top', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'top'
      ],
      [
        'label'    => esc_html__( 'Bottom', 'treweler' ),
        'selected' => in_array( 'bottom', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'bottom'
      ],
      [
        'label'    => esc_html__( 'Left', 'treweler' ),
        'selected' => in_array( 'left', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'left'
      ],
      [
        'label'    => esc_html__( 'Right', 'treweler' ),
        'selected' => in_array( 'right', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'right'
      ],
      [
        'label'    => esc_html__( 'Top-left', 'treweler' ),
        'selected' => in_array( 'top-left', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'top-left'
      ],
      [
        'label'    => esc_html__( 'Top-right', 'treweler' ),
        'selected' => in_array( 'top-right', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'top-right'
      ],
      [
        'label'    => esc_html__( 'Bottom-left', 'treweler' ),
        'selected' => in_array( 'bottom-left', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'bottom-left'
      ],
      [
        'label'    => esc_html__( 'Bottom-right', 'treweler' ),
        'selected' => in_array( 'bottom-left', isset( $meta_data->marker_position ) ? (array) $meta_data->marker_position : [] ),
        'value'    => 'bottom-right'
      ],
    ],
    'isPro' => true,
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'custom' ] ]
  ],
  [
    'type'        => 'text',
    'name'        => $prefix . 'marker_img_size',
    'placeholder' => '42',
    'postfix'     => 'px',
    'isPro' => true,
    'size'        => 'small',
    'label'       => esc_html__( 'Marker Size', 'treweler' ),
    'value'       => isset( $meta_data->marker_img_size ) ? $meta_data->marker_img_size : '',
    'toggle-row'  => [ 'related' => 'marker_style', 'value' => [ 'custom' ] ]
  ],
  [
    'type'       => 'select',
    'name'       => $prefix . 'marker_cursor',
    'id'         => 'marker_cursor',
    'isPro' => true,
    'label'      => esc_html__( 'Cursor on Hover', 'treweler' ),
    'value'      => [
      [
        'label'    => esc_html__( 'Pointer', 'treweler' ),
        'selected' => in_array( 'pointer', isset( $meta_data->marker_cursor ) ? (array) $meta_data->marker_cursor : [ 'pointer' ] ),
        'value'    => 'pointer'
      ],
      [
        'label'    => esc_html__( 'Grab', 'treweler' ),
        'selected' => in_array( 'grab', isset( $meta_data->marker_cursor ) ? (array) $meta_data->marker_cursor : [] ),
        'value'    => 'grab'
      ],
    ],
    'toggle-row' => [ 'related' => 'marker_style', 'value' => [ 'custom' ] ]
  ],
];

$fields_popup = [
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'popup_show',
    'label' => esc_html__( 'Show popup', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => in_array( 'popup_show',
          isset( $meta_data->popup_show ) ? (array) $meta_data->popup_show : [] ),
        'value'   => 'popup_show'
      ]
    ]
  ],
  [
    'type'  => 'group_simple',
    'name'  => $prefix . 'popup_heading_settings',
    'label' => esc_html__( 'Heading', 'treweler' ),
    'value' => [
      [
        'type'  => 'text',
        'name'  => $prefix . 'popup_heading',
        'value' => isset( $meta_data->popup_heading ) ? $meta_data->popup_heading : ''
      ],
      [
        'type'        => 'text',
        'postfix'     => 'px',
        'size'        => 'small',
        'name'        => $prefix . 'popup_heading_size',
        'value'       => isset( $meta_data->popup_heading_size ) ? $meta_data->popup_heading_size : '',
        'placeholder' => '16'
      ],
      [
        'type'  => 'select',
        'name'  => $prefix . 'popup_heading_font_weight',
        'value' => [
          [
            'label'    => esc_html__( 'Thin 100', 'treweler' ),
            'selected' => in_array( '100',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '100'
          ],
          [
            'label'    => esc_html__( 'Extra Light 200', 'treweler' ),
            'selected' => in_array( '200',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '200'
          ],
          [
            'label'    => esc_html__( 'Light 300', 'treweler' ),
            'selected' => in_array( '300',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '300'
          ],
          [
            'label'    => esc_html__( 'Regular 400', 'treweler' ),
            'selected' => in_array( '400',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [ '400' ] ),
            'value'    => '400'
          ],
          [
            'label'    => esc_html__( 'Medium 500', 'treweler' ),
            'selected' => in_array( '500',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '500'
          ],
          [
            'label'    => esc_html__( 'Semi Bold 600', 'treweler' ),
            'selected' => in_array( '600',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '600'
          ],
          [
            'label'    => esc_html__( 'Bold 700', 'treweler' ),
            'selected' => in_array( '700',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [ ] ),
            'value'    => '700'
          ],
          [
            'label'    => esc_html__( 'Extra Bold 800', 'treweler' ),
            'selected' => in_array( '800',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '800'
          ],
          [
            'label'    => esc_html__( 'Black 900', 'treweler' ),
            'selected' => in_array( '900',
              isset( $meta_data->popup_heading_font_weight ) ? (array) $meta_data->popup_heading_font_weight : [] ),
            'value'    => '900'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group_simple',
    'name'  => $prefix . 'popup_subheading_settings',
    'label' => esc_html__( 'Subheading', 'treweler' ),
    'value' => [
      [
        'type'  => 'text',
        'name'  => $prefix . 'popup_subheading',
        'value' => isset( $meta_data->popup_subheading ) ? $meta_data->popup_subheading : ''
      ],
      [
        'type'        => 'text',
        'postfix'     => 'px',
        'size'        => 'small',
        'name'        => $prefix . 'popup_subheading_size',
        'value'       => isset( $meta_data->popup_subheading_size ) ? $meta_data->popup_subheading_size : '',
        'placeholder' => '13'
      ],
      [
        'type'  => 'select',
        'name'  => $prefix . 'popup_subheading_font_weight',
        'value' => [
          [
            'label'    => esc_html__( 'Thin 100', 'treweler' ),
            'selected' => in_array( '100',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '100'
          ],
          [
            'label'    => esc_html__( 'Extra Light 200', 'treweler' ),
            'selected' => in_array( '200',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '200'
          ],
          [
            'label'    => esc_html__( 'Light 300', 'treweler' ),
            'selected' => in_array( '300',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '300'
          ],
          [
            'label'    => esc_html__( 'Regular 400', 'treweler' ),
            'selected' => in_array( '400',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [ '400' ] ),
            'value'    => '400'
          ],
          [
            'label'    => esc_html__( 'Medium 500', 'treweler' ),
            'selected' => in_array( '500',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '500'
          ],
          [
            'label'    => esc_html__( 'Semi Bold 600', 'treweler' ),
            'selected' => in_array( '600',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '600'
          ],
          [
            'label'    => esc_html__( 'Bold 700', 'treweler' ),
            'selected' => in_array( '700',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '700'
          ],
          [
            'label'    => esc_html__( 'Extra Bold 800', 'treweler' ),
            'selected' => in_array( '800',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '800'
          ],
          [
            'label'    => esc_html__( 'Black 900', 'treweler' ),
            'selected' => in_array( '900',
              isset( $meta_data->popup_subheading_font_weight ) ? (array) $meta_data->popup_subheading_font_weight : [] ),
            'value'    => '900'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group_simple',
    'name'  => $prefix . 'popup_description_settings',
    'label' => esc_html__( 'Description', 'treweler' ),
    'value' => [
      [
        'type'  => 'textarea',
        'name'  => $prefix . 'popup_description',
        'value' => isset( $meta_data->popup_description ) ? $meta_data->popup_description : ''
      ],
      [
        'type'        => 'text',
        'postfix'     => 'px',
        'size'        => 'small',
        'name'        => $prefix . 'popup_description_size',
        'value'       => isset( $meta_data->popup_description_size ) ? $meta_data->popup_description_size : '',
        'placeholder' => '13'
      ],
      [
        'type'  => 'select',
        'name'  => $prefix . 'popup_description_font_weight',
        'value' => [
          [
            'label'    => esc_html__( 'Thin 100', 'treweler' ),
            'selected' => in_array( '100',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '100'
          ],
          [
            'label'    => esc_html__( 'Extra Light 200', 'treweler' ),
            'selected' => in_array( '200',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '200'
          ],
          [
            'label'    => esc_html__( 'Light 300', 'treweler' ),
            'selected' => in_array( '300',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '300'
          ],
          [
            'label'    => esc_html__( 'Regular 400', 'treweler' ),
            'selected' => in_array( '400',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [ '400' ] ),
            'value'    => '400'
          ],
          [
            'label'    => esc_html__( 'Medium 500', 'treweler' ),
            'selected' => in_array( '500',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [ '400' ] ),
            'value'    => '500'
          ],
          [
            'label'    => esc_html__( 'Semi Bold 600', 'treweler' ),
            'selected' => in_array( '600',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '600'
          ],
          [
            'label'    => esc_html__( 'Bold 700', 'treweler' ),
            'selected' => in_array( '700',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '700'
          ],
          [
            'label'    => esc_html__( 'Extra Bold 800', 'treweler' ),
            'selected' => in_array( '800',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '800'
          ],
          [
            'label'    => esc_html__( 'Black 900', 'treweler' ),
            'selected' => in_array( '900',
              isset( $meta_data->popup_description_font_weight ) ? (array) $meta_data->popup_description_font_weight : [] ),
            'value'    => '900'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'gallery',
    'name'  => $prefix . 'popup_image',
    'id'    => 'treweler-popup-gallery',
    'label' => esc_html__( 'Images', 'treweler' ),
    'value' => isset( $meta_data->popup_image ) ? $meta_data->popup_image : ''
  ],
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'popup_gallery_show',
    'isPro' => true,
    'label' => esc_html__( 'Enable Image Gallery', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => false,
        'value'   => 'popup_gallery_show'
      ]
    ]
  ],
  [
    'type'  => 'select',
    'name'  => $prefix . 'popup_image_position',
    'label' => esc_html__( 'Image position', 'treweler' ),
    'value' => [
      [
        'label'    => esc_html__( 'Right', 'treweler' ),
        'selected' => in_array( 'right',
          isset( $meta_data->popup_image_position ) ? (array) $meta_data->popup_image_position : [ 'right' ] ),
        'value'    => 'right'
      ],
      [
        'label'    => esc_html__( 'Top', 'treweler' ),
        'selected' => in_array( 'top',
          isset( $meta_data->popup_image_position ) ? (array) $meta_data->popup_image_position : [] ),
        'value'    => 'top'
      ]
    ]
  ],
  [
    'type'        => 'text',
    'postfix'     => 'px',
    'size'        => 'small',
    'name'        => $prefix . 'popup_image_width',
    'label'       => esc_html__( 'Image width', 'treweler' ),
    'value'       => isset( $meta_data->popup_image_width ) ? $meta_data->popup_image_width : '',
    'placeholder' => '160'
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'popup_button',
    'label' => esc_html__( 'Button', 'treweler' ),
    'value' => [
      [
        'type'  => 'text',
        'name'  => 'text',
        'label' => esc_html__( 'Text', 'treweler' ),
        'value' => isset( $meta_data->popup_button['text'] ) ? $meta_data->popup_button['text'] : ''
      ],
      [
        'type'  => 'url',
        'name'  => 'url',
        'label' => esc_html__( 'URL', 'treweler' ),
        'value' => isset( $meta_data->popup_button['url'] ) ? $meta_data->popup_button['url'] : ''
      ],
      [
        'type'  => 'colorpicker',
        'name'  => 'color',
        'label' => esc_html__( 'Color', 'treweler' ),
        'value' => isset( $meta_data->popup_button['color'] ) ? $meta_data->popup_button['color'] : '#4a7805'
      ],
      [
        'type'  => 'checkbox',
        'name'  => 'target',
        'label' => esc_html__( 'Open in new tab', 'treweler' ),
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'target',
              isset( $meta_data->popup_button['target'] ) ? (array) $meta_data->popup_button['target'] : [] ),
            'value'   => 'target'
          ]
        ]
      ],
    ]
  ],
  [
    'type'  => 'select',
    'name'  => $prefix . 'popup_content_align',
    'label' => esc_html__( 'Content align', 'treweler' ),
    'value' => [
      [
        'label'    => esc_html__( 'Left', 'treweler' ),
        'selected' => in_array( 'left',
          isset( $meta_data->popup_content_align ) ? (array) $meta_data->popup_content_align : [ 'left' ] ),
        'value'    => 'left'
      ],
      [
        'label'    => esc_html__( 'Center', 'treweler' ),
        'selected' => in_array( 'center',
          isset( $meta_data->popup_content_align ) ? (array) $meta_data->popup_content_align : [] ),
        'value'    => 'center'
      ]
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'popup_size',
    'label' => esc_html__( 'Min width and height', 'treweler' ),
    'value' => [
      [
        'type'    => 'text',
        'postfix' => 'px',
        'size'    => 'small',
        'name'    => 'height',
        'label'   => esc_html__( 'Height', 'treweler' ),
        'value'   => isset( $meta_data->popup_size['height'] ) ? $meta_data->popup_size['height'] : ''
      ],
      [
        'type'    => 'text',
        'postfix' => 'px',
        'size'    => 'small',
        'name'    => 'width',
        'label'   => esc_html__( 'Width', 'treweler' ),
        'value'   => isset( $meta_data->popup_size['width'] ) ? $meta_data->popup_size['width'] : ''
      ],
    ]
  ],
  [
    'type'        => 'text',
    'postfix'     => 'px',
    'size'        => 'small',
    'name'        => $prefix . 'popup_border_radius',
    'label'       => esc_html__( 'Corner Radius', 'treweler' ),
    'value'       => isset( $meta_data->popup_border_radius ) ? $meta_data->popup_border_radius : '',
    'placeholder' => '0'
  ],
  [
    'type'  => 'select',
    'name'  => $prefix . 'popup_style',
    'label' => esc_html__( 'Style', 'treweler' ),
    'value' => [
      [
        'label'    => esc_html__( 'Light', 'treweler' ),
        'selected' => in_array( 'light',
          isset( $meta_data->popup_style ) ? (array) $meta_data->popup_style : [ 'light' ] ),
        'value'    => 'light'
      ],
      [
        'label'    => esc_html__( 'Dark', 'treweler' ),
        'selected' => in_array( 'dark',
          isset( $meta_data->popup_style ) ? (array) $meta_data->popup_style : [] ),
        'value'    => 'dark'
      ]
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'popup_open_group',
    'label' => esc_html__( 'Open popup on', 'treweler' ),
    'value' => [
      [
        'type'  => 'select',
        'name'  => 'open_on',
        'label' => esc_html__( 'Open popup on', 'treweler' ),
        'value' => [
          [
            'label'    => esc_html__( 'Hover', 'treweler' ),
            'selected' => in_array( 'hover',
              isset( $meta_data->popup_open_group['open_on'] ) ? (array) $meta_data->popup_open_group['open_on'] : [ 'hover' ] ),
            'value'    => 'hover'
          ],
          [
            'label'    => esc_html__( 'Click', 'treweler' ),
            'selected' => in_array( 'click',
              isset( $meta_data->popup_open_group['open_on'] ) ? (array) $meta_data->popup_open_group['open_on'] : [] ),
            'value'    => 'click'
          ],
          [
            'label'    => esc_html__( 'Always open', 'treweler' ),
            'selected' => in_array( 'always_open',
              isset( $meta_data->popup_open_group['open_on'] ) ? (array) $meta_data->popup_open_group['open_on'] : [] ),
            'value'    => 'always_open'
          ]
        ]
      ],
      [
        'type'  => 'checkbox',
        'name'  => 'open_default',
        'label' => esc_html__( 'Open by default', 'treweler' ),
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'open_default',
              isset( $meta_data->popup_open_group['open_default'] ) ? (array) $meta_data->popup_open_group['open_default'] : [] ),
            'value'   => 'open_default'
          ]
        ]
      ],
    ]
  ],
];

$fields_clusters = [
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'marker_enable_clustering',
    'label' => esc_html__( 'Enable Clustering', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => false,
        'value'   => 'marker_enable_clustering'
      ]
    ]
  ],
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'marker_enable_center_on_click',
    'label' => esc_html__( 'Center On Click', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => in_array( 'marker_enable_center_on_click',
          isset( $meta_data->marker_enable_center_on_click ) ? (array) $meta_data->marker_enable_center_on_click : [ 'marker_enable_center_on_click' ] ),
        'value'   => 'marker_enable_center_on_click'
      ]
    ]
  ]
];


ob_start();
$icon = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzIiIGhlaWdodD0iNzEiIHZpZXdCb3g9IjAgMCA3MiA3MSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00My43MzM0IDcuOTkzN0M0MC4yMzI2IDYuNzA0MTQgMzYuNDQ4NSA2IDMyLjUgNkMxNC41NTA4IDYgMCAyMC41NTA4IDAgMzguNUMwIDU2LjQ0OTIgMTQuNTUwOCA3MSAzMi41IDcxQzUwLjQ0OTIgNzEgNjUgNTYuNDQ5MiA2NSAzOC41QzY1IDM1LjAyODQgNjQuNDU1NyAzMS42ODQgNjMuNDQ3OCAyOC41NDc0QzYzLjE0NiAyOC42OTEzIDYyLjgzODYgMjguODI1NCA2Mi41MjYxIDI4Ljk0OTNDNjMuNDgzNCAzMS45NjE3IDY0IDM1LjE3MDUgNjQgMzguNUM2NCA1NS44OTcgNDkuODk3IDcwIDMyLjUgNzBDMTUuMTAzIDcwIDEgNTUuODk3IDEgMzguNUMxIDIxLjEwMyAxNS4xMDMgNyAzMi41IDdDMzYuMjkxNSA3IDM5LjkyNjYgNy42Njk4NyA0My4yOTMzIDguODk3NzJDNDMuNDMwMSA4LjU5MDggNDMuNTc3IDguMjg5MzIgNDMuNzMzNCA3Ljk5MzdaTTQ1LjY2ODUgNTEuODM0TDQ1LjY2ODUgNTEuODMzOUwzNS4zMzI1IDIwLjkzNjdMMzUuMzMyNCAyMC45MzY1QzM0Ljk0NDggMTkuNzc4NCAzMy42ODY2IDE5LjIwMDkgMzIuNTYxMiAxOS41NDI4TDMyLjU2MSAxOS41NDI5QzMxLjg4OTggMTkuNzQ2OSAzMS4zMzk4IDIwLjI1NjQgMzEuMTEyNCAyMC45MzY3TDMxLjExMjMgMjAuOTM3TDI3LjczOTcgMzEuMDE5MkgxNy4wODc5QzE1LjkwMyAzMS4wMTkyIDE0Ljg4ODkgMzEuOTU4IDE0Ljg4ODkgMzMuMTgxNEMxNC44ODg5IDMzLjg4MjYgMTUuMjMzNCAzNC41MzA2IDE1Ljc5NzkgMzQuOTMyNkwyNC4zODQ4IDQxLjA0ODhMMjAuNzc2MyA1MS44MzM5TDIwLjc3NjIgNTEuODM0QzIwLjM4MTEgNTMuMDE1NCAyMS4wODE1IDU0LjIyMDcgMjIuMjI0OCA1NC41Njg0QzIyLjkwOTIgNTQuNzc2NSAyMy42NjA3IDU0LjY1MDkgMjQuMjM3MiA1NC4yMjAyTDI0LjIzNzIgNTQuMjIwMUwzMy4wNjg3IDQ3LjYyMDNMMzMuMDY4OCA0Ny42MjAyQzMzLjE1NTUgNDcuNTU1NCAzMy4yODkyIDQ3LjU1NTQgMzMuMzc1OSA0Ny42MjAyTDMzLjM3NiA0Ny42MjAzTDQyLjIwNzUgNTQuMjIwMUw0Mi4yMDc2IDU0LjIyMDJDNDMuMTU3MyA1NC45Mjk3IDQ0LjUyOSA1NC43ODIyIDQ1LjI5MDMgNTMuODU2OEw0NS4yOTA1IDUzLjg1NjVDNDUuNzU0NCA1My4yOTIzIDQ1LjkwMjIgNTIuNTMzIDQ1LjY2ODUgNTEuODM0Wk0yOC41MjYzIDMxLjgxOTlMMzIuMDYwNyAyMS4yNTM5QzMyLjE4MDYgMjAuODk1MSAzMi40NzU2IDIwLjYxNCAzMi44NTE5IDIwLjQ5OTZDMzMuNDkzNSAyMC4zMDQ3IDM0LjE3OTUgMjAuNjQyMyAzNC4zODQxIDIxLjI1MzlMNDQuNzIwMSA1Mi4xNTEyQzQ0Ljg0MjggNTIuNTE3OSA0NC43NjcxIDUyLjkxODYgNDQuNTE4MSA1My4yMjE1QzQ0LjEwMjUgNTMuNzI2NiA0My4zMzYxIDUzLjgxNSA0Mi44MDYxIDUzLjQxOTFMMzMuOTc0NiA0Ni44MTkzQzMzLjUzMjkgNDYuNDg5MSAzMi45MTE4IDQ2LjQ4OTEgMzIuNDcwMSA0Ni44MTkzTDIzLjYzODYgNTMuNDE5MUMyMy4zMjEgNTMuNjU2NCAyMi45MDA1IDUzLjcyODYgMjIuNTE1OSA1My42MTE2QzIxLjg3NDIgNTMuNDE2NiAyMS41MjAxIDUyLjc2MjcgMjEuNzI0NiA1Mi4xNTEyTDI1LjUwNjMgNDAuODQ4N0wyNS41MTc0IDQwLjgxNTNDMjUuNDM0NSA0MC42MzYgMjUuMzA0NCA0MC40NzYxIDI1LjEzMzMgNDAuMzU0MkwxNi4zNzggMzQuMTE4QzE2LjA3MDUgMzMuODk5IDE1Ljg4ODkgMzMuNTUxMyAxNS44ODg5IDMzLjE4MTRDMTUuODg4OSAzMi41Mzk1IDE2LjQyNTYgMzIuMDE5MiAxNy4wODc5IDMyLjAxOTJIMjcuODU1MUMyOC4xMDA1IDMyLjAxOTIgMjguMzMyOCAzMS45NDY3IDI4LjUyNjMgMzEuODE5OVoiIGZpbGw9IiM1NjlEMUEiLz4KPGNpcmNsZSBjeD0iNTciIGN5PSIxNSIgcj0iMTQuNSIgc3Ryb2tlPSIjNTY5RDFBIi8+CjxwYXRoIGQ9Ik00OS43MTkyIDE4VjEyLjU2SDUwLjYxNTJWMThINDkuNzE5MlpNNTEuNjcxMiAxNi4wNzJINTAuMzY3MlYxNS4zNTJINTEuNjIzMkM1MS45OTY1IDE1LjM1MiA1Mi4yODQ1IDE1LjI1ODcgNTIuNDg3MiAxNS4wNzJDNTIuNjg5OCAxNC44ODUzIDUyLjc5MTIgMTQuNjM0NyA1Mi43OTEyIDE0LjMyQzUyLjc5MTIgMTQgNTIuNjg5OCAxMy43NDY3IDUyLjQ4NzIgMTMuNTZDNTIuMjg0NSAxMy4zNzMzIDUyLjAwNDUgMTMuMjggNTEuNjQ3MiAxMy4yOEg1MC4zNjcyVjEyLjU2SDUxLjY1NTJDNTIuMDgxOCAxMi41NiA1Mi40NDcyIDEyLjYzMiA1Mi43NTEyIDEyLjc3NkM1My4wNjA1IDEyLjkxNDcgNTMuMjk3OCAxMy4xMTQ3IDUzLjQ2MzIgMTMuMzc2QzUzLjYyODUgMTMuNjMyIDUzLjcxMTIgMTMuOTQ0IDUzLjcxMTIgMTQuMzEyQzUzLjcxMTIgMTQuODcyIDUzLjUyNDUgMTUuMzA2NyA1My4xNTEyIDE1LjYxNkM1Mi43ODMyIDE1LjkyIDUyLjI4OTggMTYuMDcyIDUxLjY3MTIgMTYuMDcyWk01NS4wMDIgMThWMTIuNTZINTUuODk4VjE4SDU1LjAwMlpNNTcuMTIyIDE1LjYzMkg1NS42NVYxNS4wOEg1Ny4wMDJDNTcuMzM4IDE1LjA4IDU3LjU5NCAxNSA1Ny43NyAxNC44NEM1Ny45NTEzIDE0LjY3NDcgNTguMDQyIDE0LjQ1MzMgNTguMDQyIDE0LjE3NkM1OC4wNDIgMTMuOTA0IDU3Ljk1MTMgMTMuNjg4IDU3Ljc3IDEzLjUyOEM1Ny41OTQgMTMuMzYyNyA1Ny4zNDMzIDEzLjI4IDU3LjAxOCAxMy4yOEg1NS42NVYxMi41Nkg1Ny4wNDJDNTcuNjI4NiAxMi41NiA1OC4wOTUzIDEyLjcwMTMgNTguNDQyIDEyLjk4NEM1OC43ODg2IDEzLjI2MTMgNTguOTYyIDEzLjY0MjcgNTguOTYyIDE0LjEyOEM1OC45NjIgMTQuNjE4NyA1OC43OTQgMTQuOTkyIDU4LjQ1OCAxNS4yNDhDNTguMTI3MyAxNS41MDQgNTcuNjgyIDE1LjYzMiA1Ny4xMjIgMTUuNjMyWk01OC4yNzQgMThMNTcuOTQ2IDE2LjU0NEM1Ny44OTggMTYuMzM2IDU3LjgzNCAxNi4xNzg3IDU3Ljc1NCAxNi4wNzJDNTcuNjc5MyAxNS45NjUzIDU3LjU3OCAxNS44OTMzIDU3LjQ1IDE1Ljg1NkM1Ny4zMjIgMTUuODE4NyA1Ny4xNTkzIDE1LjggNTYuOTYyIDE1LjhINTUuODAyVjE1LjIyNEg1Ny4wOUM1Ny40NTI2IDE1LjIyNCA1Ny43NDYgMTUuMjU4NyA1Ny45NyAxNS4zMjhDNTguMTk5MyAxNS4zOTIgNTguMzc4IDE1LjUwNjcgNTguNTA2IDE1LjY3MkM1OC42MzQgMTUuODM3MyA1OC43MzUzIDE2LjA2OTMgNTguODEgMTYuMzY4TDU5LjIxOCAxOEg1OC4yNzRaTTYyLjg2NSAxOC4xMDRDNjIuMzI2NCAxOC4xMDQgNjEuODU5NyAxNy45OTIgNjEuNDY1IDE3Ljc2OEM2MS4wNzU3IDE3LjUzODcgNjAuNzc0NCAxNy4yMTMzIDYwLjU2MSAxNi43OTJDNjAuMzUzIDE2LjM3MDcgNjAuMjQ5IDE1Ljg2OTMgNjAuMjQ5IDE1LjI4OEM2MC4yNDkgMTQuNzA2NyA2MC4zNTMgMTQuMjA1MyA2MC41NjEgMTMuNzg0QzYwLjc3NDQgMTMuMzU3MyA2MS4wNzU3IDEzLjAyOTMgNjEuNDY1IDEyLjhDNjEuODU5NyAxMi41NzA3IDYyLjMyNjQgMTIuNDU2IDYyLjg2NSAxMi40NTZDNjMuMzk4NCAxMi40NTYgNjMuODU5NyAxMi41NzA3IDY0LjI0OSAxMi44QzY0LjY0MzcgMTMuMDI5MyA2NC45NDUgMTMuMzU3MyA2NS4xNTMgMTMuNzg0QzY1LjM2NjQgMTQuMjA1MyA2NS40NzMgMTQuNzA2NyA2NS40NzMgMTUuMjg4QzY1LjQ3MyAxNS44NjkzIDY1LjM2NjQgMTYuMzcwNyA2NS4xNTMgMTYuNzkyQzY0Ljk0NSAxNy4yMTMzIDY0LjY0MzcgMTcuNTM4NyA2NC4yNDkgMTcuNzY4QzYzLjg1OTcgMTcuOTkyIDYzLjM5ODQgMTguMTA0IDYyLjg2NSAxOC4xMDRaTTYyLjg2NSAxNy4zNTJDNjMuMjE3IDE3LjM1MiA2My41MTg0IDE3LjI2OTMgNjMuNzY5IDE3LjEwNEM2NC4wMjUgMTYuOTMzMyA2NC4yMTk3IDE2LjY5NiA2NC4zNTMgMTYuMzkyQzY0LjQ5MTcgMTYuMDgyNyA2NC41NjEgMTUuNzE0NyA2NC41NjEgMTUuMjg4QzY0LjU2MSAxNC44NTYgNjQuNDkxNyAxNC40ODUzIDY0LjM1MyAxNC4xNzZDNjQuMjE5NyAxMy44NjY3IDY0LjAyNSAxMy42MjkzIDYzLjc2OSAxMy40NjRDNjMuNTE4NCAxMy4yOTMzIDYzLjIxNyAxMy4yMDggNjIuODY1IDEzLjIwOEM2Mi41MDc3IDEzLjIwOCA2Mi4yMDEgMTMuMjkzMyA2MS45NDUgMTMuNDY0QzYxLjY5NDQgMTMuNjI5MyA2MS40OTk3IDEzLjg2NjcgNjEuMzYxIDE0LjE3NkM2MS4yMjc3IDE0LjQ4NTMgNjEuMTYxIDE0Ljg1NiA2MS4xNjEgMTUuMjg4QzYxLjE2MSAxNS43MTQ3IDYxLjIyNzcgMTYuMDgyNyA2MS4zNjEgMTYuMzkyQzYxLjQ5OTcgMTYuNjk2IDYxLjY5NDQgMTYuOTMzMyA2MS45NDUgMTcuMTA0QzYyLjIwMSAxNy4yNjkzIDYyLjUwNzcgMTcuMzUyIDYyLjg2NSAxNy4zNTJaIiBmaWxsPSIjNTY5RDFBIi8+Cjwvc3ZnPgo=';
$title = esc_html__( 'Treweler Pro', 'treweler' );
$description =  $description = twerGetGoToProMessage();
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
                    <div class="col-md-3 col-lg-3 col-xl-2 pr-md-0">
                        <nav class="twer-tabs">
                            <div class="nav nav-tabs" id="twer-nav-tab" role="tablist">
                                <a class="nav-item nav-link" id="twer-nav-clusters-tab" data-toggle="tab"
                                   href="#twer-nav-clusters" role="tab" aria-controls="twer-nav-clusters"
                                   aria-selected="false"><?php echo esc_html__( 'General', 'treweler' ); ?></a>
                                <a class="nav-item nav-link active" id="twer-nav-marker-styles-tab" data-toggle="tab"
                                   href="#twer-nav-marker-styles" role="tab" aria-controls="twer-nav-marker-styles"
                                   aria-selected="true"><?php echo esc_html__( 'Marker Styles', 'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-popup-tab" data-toggle="tab"
                                   href="#twer-nav-popup" role="tab" aria-controls="twer-nav-popup"
                                   aria-selected="true"><?php echo esc_html__( 'Popup', 'treweler' ); ?></a>

                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-labels-tab" data-toggle="tab"
                                   href="#twer-nav-labels" role="tab" aria-controls="twer-nav-labels"
                                   aria-selected="false"><?php echo esc_html__( 'Text Label', 'treweler' ); ?></a>

                                  <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-custom-fields-tab" data-toggle="tab"
                                     href="#twer-nav-custom-fields" role="tab" aria-controls="twer-nav-custom-fields"
                                     aria-selected="false"><?php echo esc_html__( 'Custom Fields', 'treweler' ); ?></a>

                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-template-tab" data-toggle="tab"
                                   href="#twer-nav-template" role="tab" aria-controls="twer-nav-template"
                                   aria-selected="false"><?php echo esc_html__( 'Template', 'treweler' ); ?></a>
                            </div>
                        </nav>
                    </div>
                    <div class="col-md-9 col-lg-9 col-xl-10 pl-md-0">
                        <div class="tab-content" id="twer-Nav-tabContent">

                            <div class="tab-pane fade show active" id="twer-nav-marker-styles" role="tabpanel"
                                 aria-labelledby="twer-nav-popup-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                      <?php foreach (
                                        $fields_marker_styles

                                        as $field
                                      ) {
                                        if ( isset( $field['id'] ) ) {
                                          $element_id = $field['id'];
                                        } else {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                        }


                                        $tr_class = [ 'twer-tr-toggle' ];
                                        $tr_atts = [];

                                        if ( isset( $field['toggle_row'] ) ) {
                                          $tr_class[] = 'js-twer-tr-toggle';


                                          if ( isset( $field['toggle_row']['related_id'] ) ) {
                                            $tr_atts[] = 'id="' . $field['toggle_row']['related_id'] . '-toggle"';
                                          }

                                          if ( isset( $field['toggle_row']['trigger'] ) ) {
                                            $tr_atts[] = 'data-trigger="' . $field['toggle_row']['trigger'] . '"';
                                          }


                                        }

                                        if ( ! empty( $field['toggle-row'] ) ) {
                                          if ( ! empty( $field['toggle-row']['show'] ) ) {
                                            $tr_class[] = 'js-toggle-row';
                                          } else {
                                            $tr_class[] = 'js-toggle-row  d-none';
                                          }
                                          $tr_atts[] = 'data-related-id="' . esc_attr( $field['toggle-row']['related'] ) . '"';
                                          $att_value = $field['toggle-row']['value'];
                                          if ( is_array( $att_value ) ) {
                                            $att_value = implode( ',', $att_value );
                                          } else {
                                            $att_value = (string) $att_value;
                                          }
                                          $tr_atts[] = 'data-related-val="' . esc_attr( $att_value ) . '"';
                                        }

                                        $isPro = isset($field['isPro']) ? $field['isPro'] : false;

                                        if($isPro) {
                                          $tr_class[] = 'twer-default-row twer-is-pro-field';
                                        }
                                        ?>
                                          <tr class="<?php echo esc_attr( implode( ' ',
                                            $tr_class ) ); ?>" <?php printf('%s', implode( ', ', $tr_atts )); ?>>
                                              <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                  <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                              </th>
                                              <td>
                                                <?php
                                                $data_template = isset( $field['data_template'] ) ? implode( ' ', $field['data_template'] ) : '';
                                                ?>
                                                  <div class="twer-wrap-fields">

                                                    <?php if ( 'select' === $field['type'] ) { ?>
                                                        <div class="twer-form-group twer-form-group--select">
                                                            <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                    class="large-select"
                                                              <?php printf('%s',  $data_template); ?>
                                                                    id="<?php echo esc_attr( $element_id ); ?>">
                                                              <?php foreach ( $field['value'] as $data ) { ?>
                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                              <?php } ?>
                                                            </select>
                                                        </div>
                                                    <?php } else if ( 'picker' === $field['type'] ) { ?>
                                                        <input type="text" <?php printf('%s',  $data_template); ?> name="<?php echo esc_attr( $field['name'] ); ?>" id="<?php echo esc_attr( $element_id ); ?>" value="<?php echo esc_attr( $field['value'] ) ?>">
                                                    <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                        <input type="hidden"
                                                               name="<?php echo esc_attr( $field['name'] ); ?>"
                                                               value="">
                                                      <?php foreach ( $field['value'] as $data ) { ?>
                                                            <label for="<?php echo esc_attr( $element_id ) ?>"
                                                                   class="twer-switcher"
                                                              <?php printf('%s',  $data_template); ?>
                                                            >
                                                                <input type="checkbox"

                                                                       name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                       id="<?php echo esc_attr( $element_id ); ?>"
                                                                       value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                                <div class="twer-switcher__slider"></div>
                                                            </label>
                                                      <?php } ?>
                                                    <?php } elseif ( 'colorpicker' === $field['type'] ) { ?>
                                                        <div class="js-twer-color-picker-wrap twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>
                                                            <div class="map-text-color js-twer-color-picker">
                                                                                    <span class="color-holder"
                                                                                          style="background-color:<?php echo esc_attr( $field['value'] ) ?>;"></span>
                                                                <input type="button"
                                                                       class="text-color-picker-btn"
                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                         'treweler' ); ?>">
                                                            </div>
                                                            <!-- .color-picker-text-descr -->
                                                            <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                 acp-color="<?php echo esc_attr( $field['value'] ) ?>"
                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                 acp-show-rgb="no"
                                                                 acp-show-hsl="no"
                                                                 acp-palette-editable>
                                                            </div>
                                                            <input type="hidden"
                                                                   name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                   class="input-color input-color-field"

                                                                   id="<?php echo esc_attr( $field['id'] ); ?>"
                                                                   value="<?php echo esc_attr( $field['value'] ) ?>">
                                                        </div>
                                                    <?php } elseif ( 'colorpicker_default' === $field['type'] ) { ?>
                                                        <div class="twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>

                                                            <div class="clr-picker" style="margin: 0">
                                                                <span class="color-holder" style="background-color:<?php echo esc_attr( $field['value'] ) ?>;"></span>
                                                                <input type="button" id="color-picker-btn" value="<?php echo esc_attr__( 'Select Color', 'treweler' ); ?>">
                                                            </div>
                                                            <div class="twer-color-picker-palette color-picker"
                                                                 acp-color="<?php echo esc_attr( $field['value'] ) ?>"
                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                 acp-show-rgb="no"
                                                                 acp-show-hsl="no"
                                                                 acp-palette-editable>
                                                            </div>

                                                            <input type="hidden" name="addCustomColor" id="addCustomColor" value="<?php echo esc_attr( $custom_color ); ?>">
                                                            <input class="input-color-field" type="hidden" name="<?php echo esc_attr( $field['name'] ); ?>" id="markerColor" value="<?php echo esc_attr( $field['value'] ) ?>">


                                                        </div>

                                                    <?php } elseif ( 'text' === $field['type'] || 'url' === $field['type'] ) {

                                                      $field_class = [ 'twer-form-group twer-form-group--text' ];
                                                      $field_placeholder = '';
                                                      if ( isset( $field['size'] ) ) {
                                                        $field_class[] = 'twer-form-group--' . $field['size'];
                                                      }

                                                      if ( isset( $field['placeholder'] ) ) {
                                                        $field_placeholder = $field['placeholder'];
                                                      }
                                                      if ( isset( $field['postfix'] ) ) {
                                                        $field_class[] = 'twer-form-group--append';
                                                      }

                                                      if ( ! empty( $field['help'] ) ) {
                                                        $field_class[] = 'twer-help-input';
                                                      }
                                                      ?>

                                                        <div class="<?php echo esc_attr( implode( ' ', $field_class ) ); ?>">
                                                            <input type="<?php echo esc_attr( $field['type'] ); ?>"
                                                                   id="<?php echo esc_attr( $element_id ); ?>"
                                                                   name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                   class="large-text"
                                                              <?php printf('%s',  $data_template); ?>
                                                                   value="<?php echo esc_attr( $field['value'] ) ?>"
                                                                   placeholder="<?php echo esc_attr( $field_placeholder ); ?>">
                                                          <?php if ( isset( $field['postfix'] ) ) { ?>
                                                              <div class="twer-form-group-append">
                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field['postfix'] ); ?></span>
                                                              </div>
                                                          <?php } ?>


                                                          <?php if ( ! empty( $field['help'] ) ) { ?>
                                                              <a href="#" class="twer-help-tooltip"
                                                                 data-toggle="tooltip"
                                                                 title="<?php echo esc_attr( $field['help'] ); ?>"><span
                                                                          class="dashicons dashicons-editor-help"></span></a>
                                                          <?php } ?>
                                                        </div>
                                                    <?php } elseif ( 'textarea' === $field['type'] ) { ?>
                                                        <div class="twer-form-group twer-form-group--text">
                                                            <textarea class="large-text"
                                                                      name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                      id="<?php echo esc_attr( $element_id ); ?>"
                                                                      cols="30"
                                                                      <?php printf('%s',  $data_template); ?>
                                                                      rows="6"><?php echo esc_attr( $field['value'] ) ?></textarea>
                                                        </div>
                                                    <?php } elseif ( 'image_custom' === $field['type'] ) { ?>
                                                        <div class="twer-attach js-twer-attach-wrap-custom" <?php printf('%s',  $data_template); ?>>

                                                            <div class="twer-attach__thumb js-twer-attach-thumb-custom">
                                                              <?php if ( $field['value'] ) { ?>
                                                                  <img src="<?php echo esc_url( $field['value'] ); ?>"
                                                                       alt="">
                                                              <?php } ?>
                                                                <button type="button"

                                                                        style="<?php echo ! empty( $field['value'] ) ? 'display:none;' : 'display:block'; ?>"
                                                                        class="twer-attach__add-media js-twer-attach-add-custom"><?php echo esc_html__( 'Select File',
                                                                    'treweler' ); ?></button>

                                                                <input type="hidden"

                                                                       id="<?php echo esc_attr( $field['id'] ); ?>"
                                                                       name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                       value="<?php echo esc_attr( $field['value'] ) ?>">
                                                            </div>

                                                            <div class="twer-attach__actions js-twer-attach-actions-custom"
                                                                 style="<?php echo ! empty( $field['value'] ) ? 'display:block;' : 'display:none'; ?>">
                                                                <button type="button"
                                                                        class="button js-twer-attach-remove-custom"><?php echo esc_html__( 'Remove',
                                                                    'treweler' ); ?></button>
                                                                <button type="button"
                                                                        class="button js-twer-attach-add-custom"><?php echo esc_html__( 'Change file',
                                                                    'treweler' ); ?></button>
                                                            </div>
                                                        </div>
                                                    <?php } elseif ( 'image' === $field['type'] ) { ?>
                                                        <div class="twer-attach js-twer-attach-wrap">

                                                            <div class="twer-attach__thumb js-twer-attach-thumb">
                                                              <?php if ( $field['value'] ) { ?>
                                                                  <img src="<?php echo esc_url( $field['value'] ); ?>"
                                                                       alt="">
                                                              <?php } ?>
                                                                <button type="button"
                                                                        id="<?php echo esc_attr( $element_id ); ?>"
                                                                        style="<?php echo ! empty( $field['value'] ) ? 'display:none;' : 'display:block'; ?>"
                                                                        class="twer-attach__add-media js-twer-attach-add"><?php echo esc_html__( 'Select Image',
                                                                    'treweler' ); ?></button>

                                                                <input type="hidden"
                                                                  <?php printf('%s',  $data_template); ?>
                                                                       name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                       value="<?php echo esc_attr( $field['value'] ) ?>">
                                                            </div>

                                                            <div class="twer-attach__actions js-twer-attach-actions"
                                                                 style="<?php echo ! empty( $field['value'] ) ? 'display:block;' : 'display:none'; ?>">
                                                                <button type="button"
                                                                        class="button js-twer-attach-remove"><?php echo esc_html__( 'Remove',
                                                                    'treweler' ); ?></button>
                                                                <button type="button"
                                                                        class="button js-twer-attach-add"><?php echo esc_html__( 'Change image',
                                                                    'treweler' ); ?></button>
                                                            </div>
                                                        </div>
                                                    <?php } elseif ( 'group' === $field['type'] ) { ?>
                                                        <div class="twer-group-elements">
                                                            <div class="row">
                                                              <?php foreach ( $field['value'] as $field_group ) {

                                                                $element_id_group = trim( str_replace( '_', '-',
                                                                  $field['name'] . '_' . $field_group['name'] ),
                                                                  '-' );
                                                                $field_group['name'] = $field['name'] . '[' . $field_group['name'] . ']';

                                                                $field_class = [];
                                                                if ( isset( $field_group['postfix'] ) ) {
                                                                  $field_class[] = 'twer-form-group--append';
                                                                }

                                                                $data_template = isset( $field_group['data_template'] ) ? implode( ' ', $field_group['data_template'] ) : '';

                                                                ?>
                                                                  <div class="<?php printf('%s', 'colorpicker' === $field_group['type'] ? 'col-simple' : 'col-fixed'); ?>">
                                                                      <label for="<?php echo esc_attr( $element_id_group ); ?>"><?php echo esc_attr( $field_group['label'] ); ?></label>
                                                                    <?php if ( 'text' === $field_group['type'] || 'url' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--text <?php echo esc_attr( implode( ' ', $field_class ) ); ?>">
                                                                            <input type="<?php echo esc_attr( $field_group['type'] ); ?>"
                                                                                   id="<?php echo esc_attr( $element_id_group ); ?>"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="large-text"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                          <?php if ( isset( $field_group['postfix'] ) ) { ?>
                                                                              <div class="twer-form-group-append">
                                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field_group['postfix'] ); ?></span>
                                                                              </div>
                                                                          <?php } ?>
                                                                        </div>


                                                                    <?php } elseif ( 'select' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--select">
                                                                            <select name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                    class="large-select"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                    id="<?php echo esc_attr( $element_id_group ); ?>">
                                                                              <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                                              <?php } ?>
                                                                            </select>
                                                                        </div>


                                                                    <?php } elseif ( 'colorpicker' === $field_group['type'] ) { ?>
                                                                        <div class="js-twer-color-picker-wrap twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>
                                                                            <div class="map-text-color js-twer-color-picker">
                                                                                    <span class="color-holder"
                                                                                          style="background-color:<?php echo esc_attr( $field_group['value'] ) ?>;"></span>
                                                                                <input type="button"
                                                                                       class="text-color-picker-btn"
                                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                                         'treweler' ); ?>">
                                                                            </div>
                                                                            <!-- .color-picker-text-descr -->
                                                                            <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                                 acp-color="<?php echo esc_attr( $field_group['value'] ) ?>"
                                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                                 acp-show-rgb="no"
                                                                                 acp-show-hsl="no"
                                                                                 acp-palette-editable>
                                                                            </div>
                                                                            <input type="hidden"

                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="input-color input-color-field"
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                        </div>
                                                                    <?php } elseif ( 'checkbox' === $field_group['type'] ) { ?>
                                                                        <input type="hidden"
                                                                               name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                               value="">
                                                                      <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                            <label for="<?php echo esc_attr( $element_id_group ) ?>"
                                                                                   class="twer-switcher"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                            >
                                                                                <input type="checkbox"

                                                                                       name="<?php echo esc_attr( $field_group['name'] ); ?>[]"
                                                                                       id="<?php echo esc_attr( $element_id_group ); ?>"
                                                                                       value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                                                <div class="twer-switcher__slider"></div>
                                                                            </label>
                                                                      <?php } ?>
                                                                    <?php } ?>
                                                                  </div>
                                                              <?php } ?>
                                                            </div>
                                                        </div>
                                                    <?php } elseif ( 'group_simple' === $field['type'] ) { ?>
                                                        <div class="twer-group-elements">
                                                            <div class="row">
                                                              <?php
                                                              $simple_counter = 0;
                                                              foreach ( $field['value'] as $field_group ) {
                                                                $simple_counter ++;
                                                                $class_simple = '';
                                                                switch ( $simple_counter ) {
                                                                  case '1' :
                                                                    // $class_simple = 'col-fixed--260';
                                                                    break;
                                                                  case '2' :
                                                                    $class_simple = 'col-fixed--130';
                                                                    break;
                                                                  case '3' :
                                                                    $class_simple = 'col-fixed--200';
                                                                    break;
                                                                }

                                                                $fgi = isset( $field_group['id'] ) ? $field_group['id'] : '';
                                                                if ( 'marker_corner_radius' === $fgi ) {
                                                                  $class_simple = 'col-fixed--150';
                                                                }

                                                                $data_template = isset( $field_group['data_template'] ) ? implode( ' ', $field_group['data_template'] ) : '';
                                                                ?>
                                                                  <div style="margin-bottom: 0" class="<?php printf('%s', 'colorpicker' === $field_group['type'] ? 'col-simple' : 'col-fixed ' . $class_simple); ?>">
                                                                    <?php if ( 'text' === $field_group['type'] || 'url' === $field_group['type'] ) {

                                                                      $field_group_class = [ 'twer-form-group twer-form-group--text' ];
                                                                      $field_group_placeholder = '';
                                                                      if ( isset( $field_group['size'] ) ) {
                                                                        $field_group_class[] = 'twer-form-group--' . $field_group['size'];
                                                                      }

                                                                      if ( isset( $field_group['placeholder'] ) ) {
                                                                        $field_group_placeholder = $field_group['placeholder'];
                                                                      }
                                                                      if ( isset( $field_group['postfix'] ) ) {
                                                                        $field_group_class[] = 'twer-form-group--append';
                                                                      }

                                                                      $isset_id = isset( $field_group['id'] ) ? $field_group['id'] : '';

                                                                      if ( $isset_id ) {
                                                                        $element_id = $isset_id;
                                                                      }

                                                                      ?>
                                                                        <div class="<?php echo esc_attr( implode( ' ', $field_group_class ) ); ?>">
                                                                            <input type="<?php echo esc_attr( $field_group['type'] ); ?>"
                                                                                   id="<?php echo esc_attr( $element_id ); ?>"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="large-text"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>"
                                                                                   placeholder="<?php echo esc_attr( $field_group_placeholder ); ?>">
                                                                          <?php if ( isset( $field_group['postfix'] ) ) { ?>
                                                                              <div class="twer-form-group-append">
                                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field_group['postfix'] ); ?></span>
                                                                              </div>
                                                                          <?php } ?>
                                                                        </div>
                                                                    <?php } elseif ( 'select' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--select">
                                                                            <select name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                    class="large-select"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                    id="<?php echo esc_attr( $element_id ); ?>-select">
                                                                              <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                                              <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    <?php } elseif ( 'colorpicker' === $field_group['type'] ) {
                                                                      ?>
                                                                        <div class="js-twer-color-picker-wrap twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>
                                                                            <div class="map-text-color js-twer-color-picker">
                                                                                    <span class="color-holder"
                                                                                          style="background-color:<?php echo esc_attr( $field_group['value'] ) ?>;"></span>
                                                                                <input type="button"
                                                                                       class="text-color-picker-btn"
                                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                                         'treweler' ); ?>">
                                                                            </div>
                                                                            <!-- .color-picker-text-descr -->
                                                                            <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                                 acp-color="<?php echo esc_attr( $field_group['value'] ) ?>"
                                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                                 acp-show-rgb="no"
                                                                                 acp-show-hsl="no"
                                                                                 acp-palette-editable>
                                                                            </div>
                                                                            <input type="hidden"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="input-color input-color-field"

                                                                                   id="<?php echo esc_attr( $field_group['id'] ); ?>"
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                        </div>
                                                                      <?php
                                                                    } elseif ( 'textarea' === $field_group['type'] ) { ?>
                                                                        }
                                                                        <div class="twer-form-group twer-form-group--text">
                                                            <textarea class="large-text"
                                                                      name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                      id="<?php echo esc_attr( $element_id ); ?>"
                                                                      cols="30"
                                                                      <?php printf('%s',  $data_template); ?>
                                                                      rows="6"><?php echo esc_attr( $field_group['value'] ) ?></textarea>
                                                                        </div>
                                                                    <?php }
                                                                    ?>
                                                                  </div>
                                                              <?php } ?>
                                                            </div>
                                                        </div>
                                                    <?php } ?>

                                                  </div>
                                              </td>
                                          </tr>
                                      <?php } ?>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="twer-nav-popup" role="tabpanel"
                                 aria-labelledby="twer-nav-popup-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                      <?php foreach (
                                        $fields_popup

                                        as $field
                                      ) {
                                        $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );

                                        $tr_class = [ 'twer-tr-toggle' ];
                                        $tr_atts = [];

                                        if ( isset( $field['toggle_row'] ) ) {
                                          $tr_class[] = 'js-twer-tr-toggle';


                                          if ( isset( $field['toggle_row']['related_id'] ) ) {
                                            $tr_atts[] = 'id="' . $field['toggle_row']['related_id'] . '-toggle"';
                                          }

                                          if ( isset( $field['toggle_row']['trigger'] ) ) {
                                            $tr_atts[] = 'data-trigger="' . $field['toggle_row']['trigger'] . '"';
                                          }
                                        }

                                        $isPro = isset($field['isPro']) ? $field['isPro'] : false;

                                        if($isPro) {
                                          $tr_class[] = 'twer-default-row twer-is-pro-field';
                                        }
                                        ?>
                                          <tr class="<?php echo esc_attr( implode( ' ',
                                            $tr_class ) ); ?>" <?php printf('%s', implode( ', ', $tr_atts )); ?>>
                                              <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                  <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                              </th>
                                              <td>
                                                <?php
                                                $data_template = isset( $field['data_template'] ) ? implode( ' ', $field['data_template'] ) : '';
                                                ?>
                                                  <div class="twer-wrap-fields">

                                                    <?php if ( 'select' === $field['type'] ) { ?>
                                                        <div class="twer-form-group twer-form-group--select">
                                                            <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                    class="large-select"
                                                              <?php printf('%s',  $data_template); ?>
                                                                    id="<?php echo esc_attr( $element_id ); ?>">
                                                              <?php foreach ( $field['value'] as $data ) { ?>
                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                              <?php } ?>
                                                            </select>
                                                        </div>
                                                    <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                        <input type="hidden"
                                                               name="<?php echo esc_attr( $field['name'] ); ?>"
                                                               value="">
                                                      <?php foreach ( $field['value'] as $data ) { ?>
                                                            <label for="<?php echo esc_attr( $element_id ) ?>" class="twer-switcher" <?php printf('%s',  $data_template); ?> >
                                                                <input type="checkbox"
                                                                       name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                       id="<?php echo esc_attr( $element_id ); ?>"
                                                                       value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                                <div class="twer-switcher__slider"></div>
                                                            </label>
                                                      <?php } ?>
                                                    <?php } elseif ( 'colorpicker' === $field['type'] ) { ?>
                                                        <div class="js-twer-color-picker-wrap twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>
                                                            <div class="map-text-color js-twer-color-picker">
                                                                <span class="color-holder"
                                                                      style="background-color:<?php echo esc_attr( $field['value'] ) ?>;"></span>
                                                                <input type="button" class="text-color-picker-btn"
                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                         'treweler' ); ?>">
                                                            </div>
                                                            <!-- .color-picker-text-descr -->
                                                            <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                 acp-color="<?php echo esc_attr( $field['value'] ) ?>"
                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                 acp-show-rgb="no"
                                                                 acp-show-hsl="no"
                                                                 acp-palette-editable>
                                                            </div>
                                                            <input type="hidden"
                                                                   name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                   class="input-color input-color-field"
                                                                   value="<?php echo esc_attr( $field['value'] ) ?>">
                                                        </div>
                                                    <?php } elseif ( 'text' === $field['type'] || 'url' === $field['type'] ) {

                                                      $field_class = [ 'twer-form-group twer-form-group--text' ];
                                                      $field_placeholder = '';
                                                      if ( isset( $field['size'] ) ) {
                                                        $field_class[] = 'twer-form-group--' . $field['size'];
                                                      }

                                                      if ( isset( $field['placeholder'] ) ) {
                                                        $field_placeholder = $field['placeholder'];
                                                      }
                                                      if ( isset( $field['postfix'] ) ) {
                                                        $field_class[] = 'twer-form-group--append';
                                                      }

                                                      ?>
                                                        <div class="<?php echo esc_attr( implode( ' ', $field_class ) ); ?>">
                                                            <input type="<?php echo esc_attr( $field['type'] ); ?>"
                                                                   id="<?php echo esc_attr( $element_id ); ?>"
                                                                   name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                   class="large-text"
                                                              <?php printf('%s',  $data_template); ?>
                                                                   value="<?php echo esc_attr( $field['value'] ) ?>"
                                                                   placeholder="<?php echo esc_attr( $field_placeholder ); ?>">
                                                          <?php if ( isset( $field['postfix'] ) ) { ?>
                                                              <div class="twer-form-group-append">
                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field['postfix'] ); ?></span>
                                                              </div>
                                                          <?php } ?>
                                                        </div>
                                                    <?php } elseif ( 'textarea' === $field['type'] ) { ?>
                                                        <div class="twer-form-group twer-form-group--text">
                                                            <textarea class="large-text"
                                                                      name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                      id="<?php echo esc_attr( $element_id ); ?>"
                                                                      cols="30"
                                                                      <?php printf('%s',  $data_template); ?>
                                                                      rows="6"><?php echo esc_attr( $field['value'] ) ?></textarea>
                                                        </div>
                                                    <?php } elseif ( 'image' === $field['type'] ) { ?>
                                                        <div class="twer-attach js-twer-attach-wrap" <?php printf('%s',  $data_template); ?>>

                                                            <div class="twer-attach__thumb js-twer-attach-thumb">
                                                              <?php if ( $field['value'] ) { ?>
                                                                  <img src="<?php echo esc_url( $field['value'] ); ?>"
                                                                       alt="">
                                                              <?php } ?>
                                                                <button type="button"
                                                                        id="<?php echo esc_attr( $element_id ); ?>"
                                                                        style="<?php echo ! empty( $field['value'] ) ? 'display:none;' : 'display:block'; ?>"
                                                                        class="twer-attach__add-media js-twer-attach-add"><?php echo esc_html__( 'Select Image',
                                                                    'treweler' ); ?></button>

                                                                <input type="hidden"
                                                                       name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                       value="<?php echo esc_attr( $field['value'] ) ?>">
                                                            </div>

                                                            <div class="twer-attach__actions js-twer-attach-actions"
                                                                 style="<?php echo ! empty( $field['value'] ) ? 'display:block;' : 'display:none'; ?>">
                                                                <button type="button"
                                                                        class="button js-twer-attach-remove"><?php echo esc_html__( 'Remove',
                                                                    'treweler' ); ?></button>
                                                                <button type="button"
                                                                        class="button js-twer-attach-add"><?php echo esc_html__( 'Change image',
                                                                    'treweler' ); ?></button>
                                                            </div>
                                                        </div>
                                                    <?php } elseif ( 'gallery' === $field['type'] ) { ?>
                                                        <div class="twer-attach-gallery js-twer-attach-gallery-wrap" <?php printf('%s',  $data_template); ?>>

                                                          <?php
                                                          $gallery_value = [];
                                                          if ( ! empty( $field['value'] ) ) {

                                                            if ( filter_var( $field['value'], FILTER_VALIDATE_URL ) ) {
                                                              $attachment_id = attachment_url_to_postid( $field['value'] );
                                                              $field['value'] = $attachment_id;
                                                              $thumbnail_img = wp_get_attachment_image( $attachment_id, 'full' );
                                                              if ( $thumbnail_img ) {
                                                                $gallery_value[] = $attachment_id;
                                                                echo '<div class="twer-attach-gallery__thumb" data-id="' . esc_attr( $attachment_id ) . '"><a href="#" class="twer-attach-gallery__remove js-twer-attach-gallery-remove" title="' . __( 'Remove', 'treweler' ) . '"></a>' . $thumbnail_img . '</div>';
                                                              }
                                                            } else {
                                                              $thumbnails_ids = explode( ',', $field['value'] );
                                                              if ( ! empty( $thumbnails_ids ) && is_array( $thumbnails_ids ) ) {
                                                                foreach ( $thumbnails_ids as $thumbnail_id ) {
                                                                  $thumbnail_img = wp_get_attachment_image( $thumbnail_id, 'full' );
                                                                  if ( $thumbnail_img ) {
                                                                    $gallery_value[] = $thumbnail_id;
                                                                    echo '<div class="twer-attach-gallery__thumb" data-id="' . esc_attr( $thumbnail_id ) . '"><a href="#" class="twer-attach-gallery__remove js-twer-attach-gallery-remove" title="' . __( 'Remove', 'treweler' ) . '"></a>' . $thumbnail_img . '</div>';
                                                                  }
                                                                }
                                                              }
                                                            }
                                                          } ?>

                                                            <button type="button" class="twer-attach-gallery__add-media js-twer-attach-gallery-add"></button>

                                                            <input type="hidden" id="<?php echo esc_attr( $field['id'] ); ?>" name="<?php echo esc_attr( $field['name'] ); ?>" value="<?php echo esc_attr( implode( ',', $gallery_value ) ) ?>">
                                                        </div>
                                                    <?php } elseif ( 'group' === $field['type'] ) { ?>
                                                        <div class="twer-group-elements">
                                                            <div class="row">
                                                              <?php foreach ( $field['value'] as $field_group ) {

                                                                $element_id_group = trim( str_replace( '_', '-',
                                                                  $field['name'] . '_' . $field_group['name'] ),
                                                                  '-' );
                                                                $field_group['name'] = $field['name'] . '[' . $field_group['name'] . ']';

                                                                $field_class = [];
                                                                if ( isset( $field_group['postfix'] ) ) {
                                                                  $field_class[] = 'twer-form-group--append';
                                                                }

                                                                $data_template = isset( $field_group['data_template'] ) ? implode( ' ', $field_group['data_template'] ) : '';
                                                                ?>
                                                                  <div class="<?php printf('%s', 'colorpicker' === $field_group['type'] ? 'col-simple' : 'col-fixed'); ?>">
                                                                      <label for="<?php echo esc_attr( $element_id_group ); ?>"><?php echo esc_attr( $field_group['label'] ); ?></label>
                                                                    <?php if ( 'text' === $field_group['type'] || 'url' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--text <?php echo esc_attr( implode( ' ', $field_class ) ); ?>">
                                                                            <input type="<?php echo esc_attr( $field_group['type'] ); ?>"
                                                                                   id="<?php echo esc_attr( $element_id_group ); ?>"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="large-text"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                          <?php if ( isset( $field_group['postfix'] ) ) { ?>
                                                                              <div class="twer-form-group-append">
                                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field_group['postfix'] ); ?></span>
                                                                              </div>
                                                                          <?php } ?>
                                                                        </div>


                                                                    <?php } elseif ( 'select' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--select">
                                                                            <select name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                    class="large-select"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                    id="<?php echo esc_attr( $element_id_group ); ?>">
                                                                              <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                                              <?php } ?>
                                                                            </select>
                                                                        </div>


                                                                    <?php } elseif ( 'colorpicker' === $field_group['type'] ) { ?>
                                                                        <div class="js-twer-color-picker-wrap twer-color-picker-wrap" <?php printf('%s',  $data_template); ?>>
                                                                            <div class="map-text-color js-twer-color-picker">
                                                                                    <span class="color-holder"
                                                                                          style="background-color:<?php echo esc_attr( $field_group['value'] ) ?>;"></span>
                                                                                <input type="button"
                                                                                       class="text-color-picker-btn"
                                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                                         'treweler' ); ?>">
                                                                            </div>
                                                                            <!-- .color-picker-text-descr -->
                                                                            <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                                 acp-color="<?php echo esc_attr( $field_group['value'] ) ?>"
                                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                                 acp-show-rgb="no"
                                                                                 acp-show-hsl="no"
                                                                                 acp-palette-editable>
                                                                            </div>
                                                                            <input type="hidden"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="input-color input-color-field"
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                        </div>
                                                                    <?php } elseif ( 'checkbox' === $field_group['type'] ) { ?>
                                                                        <input type="hidden"
                                                                               name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                               value="">
                                                                      <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                            <label for="<?php echo esc_attr( $element_id_group ) ?>" <?php printf('%s',  $data_template); ?> class="twer-switcher">
                                                                                <input type="checkbox"
                                                                                       name="<?php echo esc_attr( $field_group['name'] ); ?>[]"
                                                                                       id="<?php echo esc_attr( $element_id_group ); ?>"
                                                                                       value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                                                <div class="twer-switcher__slider"></div>
                                                                            </label>
                                                                      <?php } ?>
                                                                    <?php } ?>
                                                                  </div>
                                                              <?php } ?>
                                                            </div>
                                                        </div>
                                                    <?php } elseif ( 'group_simple' === $field['type'] ) { ?>
                                                        <div class="twer-group-elements">
                                                            <div class="row">
                                                              <?php
                                                              $simple_counter = 0;
                                                              foreach ( $field['value'] as $field_group ) {
                                                                $simple_counter ++;
                                                                $class_simple = '';
                                                                switch ( $simple_counter ) {
                                                                  case '1' :
                                                                    $class_simple = 'col-fixed--260';
                                                                    break;
                                                                  case '2' :
                                                                    $class_simple = 'col-fixed--130';
                                                                    break;
                                                                  case '3' :
                                                                    $class_simple = 'col-fixed--200';
                                                                    break;
                                                                }

                                                                $data_template = isset( $field_group['data_template'] ) ? implode( ' ', $field_group['data_template'] ) : '';
                                                                ?>
                                                                  <div class="<?php printf('%s', 'colorpicker' === $field_group['type'] ? 'col-simple' : 'col-fixed ' . $class_simple); ?>">
                                                                    <?php if ( 'text' === $field_group['type'] || 'url' === $field_group['type'] ) {

                                                                      $field_group_class = [ 'twer-form-group twer-form-group--text' ];
                                                                      $field_group_placeholder = '';
                                                                      if ( isset( $field_group['size'] ) ) {
                                                                        $field_group_class[] = 'twer-form-group--' . $field_group['size'];
                                                                      }

                                                                      if ( isset( $field_group['placeholder'] ) ) {
                                                                        $field_group_placeholder = $field_group['placeholder'];
                                                                      }
                                                                      if ( isset( $field_group['postfix'] ) ) {
                                                                        $field_group_class[] = 'twer-form-group--append';
                                                                      }

                                                                      ?>
                                                                        <div class="<?php echo esc_attr( implode( ' ', $field_group_class ) ); ?>">
                                                                            <input type="<?php echo esc_attr( $field_group['type'] ); ?>"
                                                                                   id="<?php echo esc_attr( $element_id ); ?>"
                                                                                   name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                   class="large-text"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                   value="<?php echo esc_attr( $field_group['value'] ) ?>"
                                                                                   placeholder="<?php echo esc_attr( $field_group_placeholder ); ?>">
                                                                          <?php if ( isset( $field_group['postfix'] ) ) { ?>
                                                                              <div class="twer-form-group-append">
                                                                                  <span class="twer-form-group-append__text"><?php echo esc_html( $field_group['postfix'] ); ?></span>
                                                                              </div>
                                                                          <?php } ?>
                                                                        </div>
                                                                    <?php } elseif ( 'select' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--select">
                                                                            <select name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                    class="large-select"
                                                                              <?php printf('%s',  $data_template); ?>
                                                                                    id="<?php echo esc_attr( $element_id ); ?>">
                                                                              <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                                  <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                                              <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    <?php } elseif ( 'textarea' === $field_group['type'] ) { ?>
                                                                        <div class="twer-form-group twer-form-group--text">
                                                            <textarea class="large-text"
                                                                      name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                      id="<?php echo esc_attr( $element_id ); ?>"
                                                                      cols="30"
                                                                      <?php printf('%s',  $data_template); ?>
                                                                      rows="6"><?php echo esc_attr( $field_group['value'] ) ?></textarea>
                                                                        </div>
                                                                    <?php }
                                                                    ?>
                                                                  </div>
                                                              <?php } ?>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                  </div>
                                              </td>
                                          </tr>
                                      <?php } ?>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="twer-nav-clusters" role="tabpanel"
                                 aria-labelledby="twer-nav-clusters-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>
                                        <?php foreach ( $fields_clusters as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );

                                          $tdClass = '';
                                          if($field['name'] === '_treweler_marker_enable_clustering')  {
                                            $tdClass = 'twer-default-row twer-is-pro-field';
                                          }
                                          ?>
                                            <tr class="<?php printf('%s',  $tdClass); ?>">
                                                <th>
                                                    <label for="<?php echo esc_attr( $element_id ); ?>">
                                                      <?php echo esc_html( $field['label'] ); ?>
                                                    </label>
                                                </th>
                                                <td>
                                                  <?php
                                                  $data_template = isset( $field['data_template'] ) ? implode( ' ', $field['data_template'] ) : '';
                                                  ?>
                                                    <div class="twer-wrap-fields">

                                                      <?php if ( 'checkbox' === $field['type'] ) { ?>
                                                          <input type="hidden"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 value="">
                                                        <?php foreach ( $field['value'] as $data ) { ?>
                                                              <label for="<?php echo esc_attr( $element_id ) ?>" <?php printf('%s',  $data_template); ?> class="twer-switcher">
                                                                  <input type="checkbox"
                                                                         name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                         id="<?php echo esc_attr( $element_id ); ?>"
                                                                         value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                                  <div class="twer-switcher__slider"></div>
                                                              </label>
                                                        <?php } ?>
                                                      <?php } ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="twer-nav-labels" role="tabpanel" aria-labelledby="twer-nav-labels-tab"><?php printf('%s',  $goToProMessage); ?></div>

                            <div class="tab-pane fade" id="twer-nav-custom-fields" role="tabpanel" aria-labelledby="twer-nav-custom-fields-tab"><?php printf('%s',  $goToProMessage); ?></div>

                            <div class="tab-pane fade" id="twer-nav-template" role="tabpanel" aria-labelledby="twer-nav-template-tab"><?php printf('%s',  $goToProMessage); ?></div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

