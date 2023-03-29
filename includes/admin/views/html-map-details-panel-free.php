<?php
/**
 * Map details meta box.
 *
 * @package Treweler/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

$post_id = isset( $post->ID ) ? $post->ID : '';
$prefix = '_treweler_';
$meta_data = twer_get_data( $post_id );
$post_meta_old = get_post_meta( $post_id );

$name = get_post_meta( $post_id, '_treweler_map_details_name', true );
$name_color = get_post_meta( $post_id, '_treweler_map_details_name_color', true );
$name_color = $name_color != '' ? $name_color : '#000';
$desc = get_post_meta( $post_id, '_treweler_map_details_description', true );
$desc_color = get_post_meta( $post_id, '_treweler_map_details_description_color', true );
$desc_color = $desc_color != '' ? $desc_color : '#000';
$position = get_post_meta( $post_id, '_treweler_map_details_position', true );
$projection = get_post_meta( $post_id, '_treweler_map_projection', true );
$custom_color = get_option( 'treweler_mapbox_colorpicker_custom_color' );
$defaultColors = '#F44336|#EC407A|#E046C6|#B94AEF|#8559FF|#317DFC|#426D7E|#027F71|#008A43|#238C28|#4B7715|#756B11|#C06018|#9B5A45|#505050|#00B0F6|#00C5AF|#00BC5B|#18AF1F|#5DA900|#A19100|#FF7814|#FF5D28|#FFFFFF|#000000|';
$logoSize = get_post_meta( $post_id, '_treweler_map_details_logo_size', true );

$fields_attribution = [
  [
    'type'  => 'select',
    'name'  => $prefix . 'wordmark_position',
    'label' => esc_html__( 'Wordmark position', 'treweler' ),
    'id'    => 'twer-wordmark-position',
    'value' => [
      'top-left'     => [
        'title'    => esc_html__( 'Top Left', 'treweler' ),
        'selected' => in_array( 'top-left',
          isset( $meta_data->wordmark_position ) ? (array) $meta_data->wordmark_position : [] )
      ],
      'top-right'    => [
        'title'    => esc_html__( 'Top Right', 'treweler' ),
        'selected' => in_array( 'top-right',
          isset( $meta_data->wordmark_position ) ? (array) $meta_data->wordmark_position : [] )
      ],
      'bottom-left'  => [
        'title'    => esc_html__( 'Bottom Left', 'treweler' ),
        'selected' => in_array( 'bottom-left',
          isset( $meta_data->wordmark_position ) ? (array) $meta_data->wordmark_position : [ 'bottom-left' ] )
      ],
      'bottom-right' => [
        'title'    => esc_html__( 'Bottom Right', 'treweler' ),
        'selected' => in_array( 'bottom-right',
          isset( $meta_data->wordmark_position ) ? (array) $meta_data->wordmark_position : [] )
      ]
    ]
  ],
  [
    'type'  => 'select',
    'name'  => $prefix . 'attribution_position',
    'label' => esc_html__( 'Attribution position', 'treweler' ),
    'id'    => 'twer-attribution-position',
    'value' => [
      'top-left'     => [
        'title'    => esc_html__( 'Top Left', 'treweler' ),
        'selected' => in_array( 'top-left',
          isset( $meta_data->attribution_position ) ? (array) $meta_data->attribution_position : [] )
      ],
      'top-right'    => [
        'title'    => esc_html__( 'Top Right', 'treweler' ),
        'selected' => in_array( 'top-right',
          isset( $meta_data->attribution_position ) ? (array) $meta_data->attribution_position : [] )
      ],
      'bottom-left'  => [
        'title'    => esc_html__( 'Bottom Left', 'treweler' ),
        'selected' => in_array( 'bottom-left',
          isset( $meta_data->attribution_position ) ? (array) $meta_data->attribution_position : [] )
      ],
      'bottom-right' => [
        'title'    => esc_html__( 'Bottom Right', 'treweler' ),
        'selected' => in_array( 'bottom-right',
          isset( $meta_data->attribution_position ) ? (array) $meta_data->attribution_position : [ 'bottom-right' ] )
      ]
    ]
  ],
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'compact_attribution',
    'id'    => 'twer-compact-attribution',
    'label' => esc_html__( 'Compact attribution', 'treweler' ),
    'value' => [
      'compact_attribution' => [
        'title'   => '',
        'checked' => in_array( 'compact_attribution',
          isset( $meta_data->compact_attribution ) ? (array) $meta_data->compact_attribution : [] )
      ]
    ]
  ]
];

$fields_controls = [
  [
    'type'  => 'group',
    'name'  => $prefix . 'map_controls',
    'label' => esc_html__( 'Distance Scale', 'treweler' ),
    'value' => [
      [
        'type'  => 'checkbox',
        'name'  => 'distance_scale',
        'class' => 'col-fixed col-fixed--90',
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'distance_scale',
              isset( $meta_data->map_controls['distance_scale'] ) ? (array) $meta_data->map_controls['distance_scale'] : [] ),
            'value'   => 'distance_scale'
          ]
        ]
      ],
      [
        'type'  => 'select',
        'name'  => 'distance_position',
        'value' => [
          [
            'label'    => esc_html__( 'Top Left', 'treweler' ),
            'selected' => in_array( 'top-left',
              isset( $meta_data->map_controls['distance_position'] ) ? (array) $meta_data->map_controls['distance_position'] : [] ),
            'value'    => 'top-left'
          ],
          [
            'label'    => esc_html__( 'Top Right', 'treweler' ),
            'selected' => in_array( 'top-right',
              isset( $meta_data->map_controls['distance_position'] ) ? (array) $meta_data->map_controls['distance_position'] : [] ),
            'value'    => 'top-right'
          ],
          [
            'label'    => esc_html__( 'Bottom Left', 'treweler' ),
            'selected' => in_array( 'bottom-left',
              isset( $meta_data->map_controls['distance_position'] ) ? (array) $meta_data->map_controls['distance_position'] : [] ),
            'value'    => 'bottom-left'
          ],
          [
            'label'    => esc_html__( 'Bottom Right', 'treweler' ),
            'selected' => in_array( 'bottom-right',
              isset( $meta_data->map_controls['distance_position'] ) ? (array) $meta_data->map_controls['distance_position'] : [ 'bottom-right' ] ),
            'value'    => 'bottom-right'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'map_controls',
    'label' => esc_html__( 'Fullscreen', 'treweler' ),
    'value' => [
      [
        'type'  => 'checkbox',
        'name'  => 'fullscreen',
        'class' => 'col-fixed col-fixed--90',
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'fullscreen',
              isset( $meta_data->map_controls['fullscreen'] ) ? (array) $meta_data->map_controls['fullscreen'] : [] ),
            'value'   => 'fullscreen'
          ]
        ]
      ],
      [
        'type'  => 'select',
        'name'  => 'fullscreen_position',
        'value' => [
          [
            'label'    => esc_html__( 'Top Left', 'treweler' ),
            'selected' => in_array( 'top-left',
              isset( $meta_data->map_controls['fullscreen_position'] ) ? (array) $meta_data->map_controls['fullscreen_position'] : [] ),
            'value'    => 'top-left'
          ],
          [
            'label'    => esc_html__( 'Top Right', 'treweler' ),
            'selected' => in_array( 'top-right',
              isset( $meta_data->map_controls['fullscreen_position'] ) ? (array) $meta_data->map_controls['fullscreen_position'] : [ 'top-right' ] ),
            'value'    => 'top-right'
          ],
          [
            'label'    => esc_html__( 'Bottom Left', 'treweler' ),
            'selected' => in_array( 'bottom-left',
              isset( $meta_data->map_controls['fullscreen_position'] ) ? (array) $meta_data->map_controls['fullscreen_position'] : [] ),
            'value'    => 'bottom-left'
          ],
          [
            'label'    => esc_html__( 'Bottom Right', 'treweler' ),
            'selected' => in_array( 'bottom-right',
              isset( $meta_data->map_controls['fullscreen_position'] ) ? (array) $meta_data->map_controls['fullscreen_position'] : [] ),
            'value'    => 'bottom-right'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'map_controls',
    'label' => esc_html__( 'Search', 'treweler' ),
    'value' => [
      [
        'type'  => 'checkbox',
        'name'  => 'search',
        'class' => 'col-fixed col-fixed--90',
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'search',
              isset( $meta_data->map_controls['search'] ) ? (array) $meta_data->map_controls['search'] : [] ),
            'value'   => 'search'
          ]
        ]
      ],
      [
        'type'  => 'select',
        'name'  => 'search_position',
        'value' => [
          [
            'label'    => esc_html__( 'Top Left', 'treweler' ),
            'selected' => in_array( 'top-left',
              isset( $meta_data->map_controls['search_position'] ) ? (array) $meta_data->map_controls['search_position'] : [ 'top-left' ] ),
            'value'    => 'top-left'
          ],
          [
            'label'    => esc_html__( 'Top Right', 'treweler' ),
            'selected' => in_array( 'top-right',
              isset( $meta_data->map_controls['search_position'] ) ? (array) $meta_data->map_controls['search_position'] : [] ),
            'value'    => 'top-right'
          ],
          [
            'label'    => esc_html__( 'Bottom Left', 'treweler' ),
            'selected' => in_array( 'bottom-left',
              isset( $meta_data->map_controls['search_position'] ) ? (array) $meta_data->map_controls['search_position'] : [] ),
            'value'    => 'bottom-left'
          ],
          [
            'label'    => esc_html__( 'Bottom Right', 'treweler' ),
            'selected' => in_array( 'bottom-right',
              isset( $meta_data->map_controls['search_position'] ) ? (array) $meta_data->map_controls['search_position'] : [] ),
            'value'    => 'bottom-right'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'map_controls',
    'label' => esc_html__( 'Zoom & Pan', 'treweler' ),
    'value' => [
      [
        'type'  => 'checkbox',
        'name'  => 'zoom_pan',
        'class' => 'col-fixed col-fixed--90',
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'zoom_pan',
              isset( $meta_data->map_controls['zoom_pan'] ) ? (array) $meta_data->map_controls['zoom_pan'] : [] ),
            'value'   => 'zoom_pan'
          ]
        ]
      ],
      [
        'type'  => 'select',
        'name'  => 'zoom_pan_position',
        'value' => [
          [
            'label'    => esc_html__( 'Top Left', 'treweler' ),
            'selected' => in_array( 'top-left',
              isset( $meta_data->map_controls['zoom_pan_position'] ) ? (array) $meta_data->map_controls['zoom_pan_position'] : [] ),
            'value'    => 'top-left'
          ],
          [
            'label'    => esc_html__( 'Top Right', 'treweler' ),
            'selected' => in_array( 'top-right',
              isset( $meta_data->map_controls['zoom_pan_position'] ) ? (array) $meta_data->map_controls['zoom_pan_position'] : [ 'top-right' ] ),
            'value'    => 'top-right'
          ],
          [
            'label'    => esc_html__( 'Bottom Left', 'treweler' ),
            'selected' => in_array( 'bottom-left',
              isset( $meta_data->map_controls['zoom_pan_position'] ) ? (array) $meta_data->map_controls['zoom_pan_position'] : [] ),
            'value'    => 'bottom-left'
          ],
          [
            'label'    => esc_html__( 'Bottom Right', 'treweler' ),
            'selected' => in_array( 'bottom-right',
              isset( $meta_data->map_controls['zoom_pan_position'] ) ? (array) $meta_data->map_controls['zoom_pan_position'] : [] ),
            'value'    => 'bottom-right'
          ],
        ]
      ],
    ]
  ],
  [
    'type'  => 'group',
    'name'  => $prefix . 'map_controls',
    'label' => esc_html__( 'Geolocate', 'treweler' ),
    'value' => [
      [
        'type'  => 'checkbox',
        'name'  => 'geolocate',
        'class' => 'col-fixed col-fixed--90',
        'value' => [
          [
            'label'   => '',
            'checked' => in_array( 'geolocate',
              isset( $meta_data->map_controls['geolocate'] ) ? (array) $meta_data->map_controls['geolocate'] : [] ),
            'value'   => 'geolocate'
          ]
        ]
      ],
      [
        'type'  => 'select',
        'name'  => 'geolocate_position',
        'value' => [
          [
            'label'    => esc_html__( 'Top Left', 'treweler' ),
            'selected' => in_array( 'top-left',
              isset( $meta_data->map_controls['geolocate_position'] ) ? (array) $meta_data->map_controls['geolocate_position'] : [] ),
            'value'    => 'top-left'
          ],
          [
            'label'    => esc_html__( 'Top Right', 'treweler' ),
            'selected' => in_array( 'top-right',
              isset( $meta_data->map_controls['geolocate_position'] ) ? (array) $meta_data->map_controls['geolocate_position'] : [ 'top-right' ] ),
            'value'    => 'top-right'
          ],
          [
            'label'    => esc_html__( 'Bottom Left', 'treweler' ),
            'selected' => in_array( 'bottom-left',
              isset( $meta_data->map_controls['geolocate_position'] ) ? (array) $meta_data->map_controls['geolocate_position'] : [] ),
            'value'    => 'bottom-left'
          ],
          [
            'label'    => esc_html__( 'Bottom Right', 'treweler' ),
            'selected' => in_array( 'bottom-right',
              isset( $meta_data->map_controls['geolocate_position'] ) ? (array) $meta_data->map_controls['geolocate_position'] : [] ),
            'value'    => 'bottom-right'
          ],
        ]
      ],
    ]
  ],
];

$fields_camera = [
  [
    'type'  => 'range',
    'name'  => $prefix . 'camera_initial_bearing',
    'label' => esc_html__( 'Initial Bearing', 'treweler' ),
    'value' => [
      'current' => isset( $meta_data->camera_initial_bearing ) ? $meta_data->camera_initial_bearing : '0',
      'min'     => '-360',
      'max'     => '360',
      'step'    => '0.01'
    ],
    'help'  => esc_html__( "The map's angle of rotation, measured in degrees counter-clockwise from north.",
      'treweler' )
  ],
  [
    'type'  => 'range',
    'name'  => $prefix . 'camera_initial_pitch',
    'label' => esc_html__( 'Initial Pitch', 'treweler' ),
    'value' => [
      'current' => isset( $meta_data->camera_initial_pitch ) ? $meta_data->camera_initial_pitch : '0',
      'min'     => '0',
      'max'     => '85',
      'step'    => '0.01'
    ],
    'help'  => esc_html__( "The map's angle towards the horizon measured in degrees.",
      'treweler' )
  ],
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'camera_bearing',
    'label' => esc_html__( 'Allow Pitch & Bearing', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => in_array( 'camera_bearing',
          isset( $meta_data->camera_bearing ) ? (array) $meta_data->camera_bearing : [] ),
        'value'   => 'camera_bearing'
      ]
    ]
  ],

  [
    'type'   => 'multirange',
    'name'   => $prefix . 'camera_pitch_mr',
    'label'  => esc_html__( 'Pitch Range', 'treweler' ),
    'fields' => [
      [
        'name'  => $prefix . 'camera_min_pitch',
        'label' => esc_html__( 'Minimum Pitch', 'treweler' ),
        'value' => [
          'current' => isset( $meta_data->camera_min_pitch ) ? $meta_data->camera_min_pitch : '0',
          'min'     => '0',
          'max'     => '85',
          'step'    => '0.01'
        ],
      ],
      [
        'name'  => $prefix . 'camera_max_pitch',
        'label' => esc_html__( 'Maximum Pitch', 'treweler' ),
        'value' => [
          'current' => isset( $meta_data->camera_max_pitch ) ? $meta_data->camera_max_pitch : '85',
          'min'     => '0',
          'max'     => '85',
          'step'    => '0.01'
        ],
      ]
    ]
  ],
];

$fields_preloader = [
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'enable_preloader',
    'label' => esc_html__( 'Enable Preloader', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => in_array( 'enable_preloader',
          isset( $meta_data->enable_preloader ) ? (array) $meta_data->enable_preloader : [] ),
        'value'   => 'enable_preloader'
      ]
    ]
  ],
  [
    'type'  => 'colorpicker',
    'name'  => $prefix . 'preloader_background_color',
    'label' => esc_html__( 'Background Color', 'treweler' ),
    'value' => isset( $meta_data->preloader_background_color ) ? $meta_data->preloader_background_color : '#0F0F0F'
  ],
  [
    'type'   => 'textcolorpicker',
    'name'   => $prefix . 'preloader_text_with_color',
    'label'  => esc_html__( 'Preloader Text', 'treweler' ),
    'fields' => [
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'preloader_text',
        'label' => esc_html__( 'Text', 'treweler' ),
        'value' => isset( $meta_data->preloader_text ) ? $meta_data->preloader_text : ''
      ],
      [
        'type'  => 'colorpicker',
        'name'  => $prefix . 'preloader_text_color',
        'label' => esc_html__( 'Color', 'treweler' ),
        'value' => isset( $meta_data->preloader_text_color ) ? $meta_data->preloader_text_color : '#FFFFFF',
      ],
    ]
  ],
  [
    'type'  => 'checkbox',
    'name'  => $prefix . 'preloader_enable_percentage',
    'label' => esc_html__( 'Enable Percentage', 'treweler' ),
    'value' => [
      [
        'label'   => '',
        'checked' => in_array( 'preloader_enable_percentage',
          isset( $meta_data->preloader_enable_percentage ) ? (array) $meta_data->preloader_enable_percentage : [ 'preloader_enable_percentage' ] ),
        'value'   => 'preloader_enable_percentage'
      ]
    ]
  ],
  [
    'type'  => 'colorpicker',
    'name'  => $prefix . 'preloader_percentage_color',
    'label' => esc_html__( 'Percentage Color', 'treweler' ),
    'value' => isset( $meta_data->preloader_percentage_color ) ? $meta_data->preloader_percentage_color : '#4D4D4D'
  ],
  [
    'type'  => 'image',
    'name'  => $prefix . 'preloader_popup_image',
    'label' => esc_html__( 'Image', 'treweler' ),
    'value' => isset( $meta_data->preloader_popup_image ) ? $meta_data->preloader_popup_image : ''
  ],
];

$fields_languanges = [
  [
    'type'  => 'select',
    'name'  => $prefix . 'map_languanges',
    'label' => esc_html__( 'Languanges', 'treweler' ),
    'id'    => 'twer-map-languanges',
    'value' => [
      [
        'value'    => 'browser',
        'label'    => esc_html__( 'Browser Language', 'treweler' ),
        'selected' => in_array( 'browser',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [ 'browser' ] )
      ],
      [
        'value'    => 'mul',
        'label'    => esc_html__( 'Multilingual', 'treweler' ),
        'selected' => in_array( 'mul',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'ar',
        'label'    => esc_html__( 'Arabic', 'treweler' ),
        'selected' => in_array( 'ar',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'zh-Hans',
        'label'    => esc_html__( 'Chinese Simplified', 'treweler' ),
        'selected' => in_array( 'zh-Hans',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'zh-Hant',
        'label'    => esc_html__( 'Chinese Traditional', 'treweler' ),
        'selected' => in_array( 'zh-Hant',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'en',
        'label'    => esc_html__( 'English', 'treweler' ),
        'selected' => in_array( 'en',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'fr',
        'label'    => esc_html__( 'French', 'treweler' ),
        'selected' => in_array( 'fr',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'de',
        'label'    => esc_html__( 'German', 'treweler' ),
        'selected' => in_array( 'de',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'it',
        'label'    => esc_html__( 'Italian', 'treweler' ),
        'selected' => in_array( 'it',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'ja',
        'label'    => esc_html__( 'Japanese', 'treweler' ),
        'selected' => in_array( 'ja',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'ko',
        'label'    => esc_html__( 'Korean', 'treweler' ),
        'selected' => in_array( 'ko',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'pt',
        'label'    => esc_html__( 'Portuguese', 'treweler' ),
        'selected' => in_array( 'pt',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'ru',
        'label'    => esc_html__( 'Russian', 'treweler' ),
        'selected' => in_array( 'ru',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ],
      [
        'value'    => 'es',
        'label'    => esc_html__( 'Spanish', 'treweler' ),
        'selected' => in_array( 'es',
          isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [] )
      ]
    ],
    'help'  => esc_html__( 'Language settings are not fully supported for Streets, Outdoors, Satellite and custom styles.',
      'treweler' )
  ],
];

ob_start();
$icon = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzIiIGhlaWdodD0iNzEiIHZpZXdCb3g9IjAgMCA3MiA3MSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00My43MzM0IDcuOTkzN0M0MC4yMzI2IDYuNzA0MTQgMzYuNDQ4NSA2IDMyLjUgNkMxNC41NTA4IDYgMCAyMC41NTA4IDAgMzguNUMwIDU2LjQ0OTIgMTQuNTUwOCA3MSAzMi41IDcxQzUwLjQ0OTIgNzEgNjUgNTYuNDQ5MiA2NSAzOC41QzY1IDM1LjAyODQgNjQuNDU1NyAzMS42ODQgNjMuNDQ3OCAyOC41NDc0QzYzLjE0NiAyOC42OTEzIDYyLjgzODYgMjguODI1NCA2Mi41MjYxIDI4Ljk0OTNDNjMuNDgzNCAzMS45NjE3IDY0IDM1LjE3MDUgNjQgMzguNUM2NCA1NS44OTcgNDkuODk3IDcwIDMyLjUgNzBDMTUuMTAzIDcwIDEgNTUuODk3IDEgMzguNUMxIDIxLjEwMyAxNS4xMDMgNyAzMi41IDdDMzYuMjkxNSA3IDM5LjkyNjYgNy42Njk4NyA0My4yOTMzIDguODk3NzJDNDMuNDMwMSA4LjU5MDggNDMuNTc3IDguMjg5MzIgNDMuNzMzNCA3Ljk5MzdaTTQ1LjY2ODUgNTEuODM0TDQ1LjY2ODUgNTEuODMzOUwzNS4zMzI1IDIwLjkzNjdMMzUuMzMyNCAyMC45MzY1QzM0Ljk0NDggMTkuNzc4NCAzMy42ODY2IDE5LjIwMDkgMzIuNTYxMiAxOS41NDI4TDMyLjU2MSAxOS41NDI5QzMxLjg4OTggMTkuNzQ2OSAzMS4zMzk4IDIwLjI1NjQgMzEuMTEyNCAyMC45MzY3TDMxLjExMjMgMjAuOTM3TDI3LjczOTcgMzEuMDE5MkgxNy4wODc5QzE1LjkwMyAzMS4wMTkyIDE0Ljg4ODkgMzEuOTU4IDE0Ljg4ODkgMzMuMTgxNEMxNC44ODg5IDMzLjg4MjYgMTUuMjMzNCAzNC41MzA2IDE1Ljc5NzkgMzQuOTMyNkwyNC4zODQ4IDQxLjA0ODhMMjAuNzc2MyA1MS44MzM5TDIwLjc3NjIgNTEuODM0QzIwLjM4MTEgNTMuMDE1NCAyMS4wODE1IDU0LjIyMDcgMjIuMjI0OCA1NC41Njg0QzIyLjkwOTIgNTQuNzc2NSAyMy42NjA3IDU0LjY1MDkgMjQuMjM3MiA1NC4yMjAyTDI0LjIzNzIgNTQuMjIwMUwzMy4wNjg3IDQ3LjYyMDNMMzMuMDY4OCA0Ny42MjAyQzMzLjE1NTUgNDcuNTU1NCAzMy4yODkyIDQ3LjU1NTQgMzMuMzc1OSA0Ny42MjAyTDMzLjM3NiA0Ny42MjAzTDQyLjIwNzUgNTQuMjIwMUw0Mi4yMDc2IDU0LjIyMDJDNDMuMTU3MyA1NC45Mjk3IDQ0LjUyOSA1NC43ODIyIDQ1LjI5MDMgNTMuODU2OEw0NS4yOTA1IDUzLjg1NjVDNDUuNzU0NCA1My4yOTIzIDQ1LjkwMjIgNTIuNTMzIDQ1LjY2ODUgNTEuODM0Wk0yOC41MjYzIDMxLjgxOTlMMzIuMDYwNyAyMS4yNTM5QzMyLjE4MDYgMjAuODk1MSAzMi40NzU2IDIwLjYxNCAzMi44NTE5IDIwLjQ5OTZDMzMuNDkzNSAyMC4zMDQ3IDM0LjE3OTUgMjAuNjQyMyAzNC4zODQxIDIxLjI1MzlMNDQuNzIwMSA1Mi4xNTEyQzQ0Ljg0MjggNTIuNTE3OSA0NC43NjcxIDUyLjkxODYgNDQuNTE4MSA1My4yMjE1QzQ0LjEwMjUgNTMuNzI2NiA0My4zMzYxIDUzLjgxNSA0Mi44MDYxIDUzLjQxOTFMMzMuOTc0NiA0Ni44MTkzQzMzLjUzMjkgNDYuNDg5MSAzMi45MTE4IDQ2LjQ4OTEgMzIuNDcwMSA0Ni44MTkzTDIzLjYzODYgNTMuNDE5MUMyMy4zMjEgNTMuNjU2NCAyMi45MDA1IDUzLjcyODYgMjIuNTE1OSA1My42MTE2QzIxLjg3NDIgNTMuNDE2NiAyMS41MjAxIDUyLjc2MjcgMjEuNzI0NiA1Mi4xNTEyTDI1LjUwNjMgNDAuODQ4N0wyNS41MTc0IDQwLjgxNTNDMjUuNDM0NSA0MC42MzYgMjUuMzA0NCA0MC40NzYxIDI1LjEzMzMgNDAuMzU0MkwxNi4zNzggMzQuMTE4QzE2LjA3MDUgMzMuODk5IDE1Ljg4ODkgMzMuNTUxMyAxNS44ODg5IDMzLjE4MTRDMTUuODg4OSAzMi41Mzk1IDE2LjQyNTYgMzIuMDE5MiAxNy4wODc5IDMyLjAxOTJIMjcuODU1MUMyOC4xMDA1IDMyLjAxOTIgMjguMzMyOCAzMS45NDY3IDI4LjUyNjMgMzEuODE5OVoiIGZpbGw9IiM1NjlEMUEiLz4KPGNpcmNsZSBjeD0iNTciIGN5PSIxNSIgcj0iMTQuNSIgc3Ryb2tlPSIjNTY5RDFBIi8+CjxwYXRoIGQ9Ik00OS43MTkyIDE4VjEyLjU2SDUwLjYxNTJWMThINDkuNzE5MlpNNTEuNjcxMiAxNi4wNzJINTAuMzY3MlYxNS4zNTJINTEuNjIzMkM1MS45OTY1IDE1LjM1MiA1Mi4yODQ1IDE1LjI1ODcgNTIuNDg3MiAxNS4wNzJDNTIuNjg5OCAxNC44ODUzIDUyLjc5MTIgMTQuNjM0NyA1Mi43OTEyIDE0LjMyQzUyLjc5MTIgMTQgNTIuNjg5OCAxMy43NDY3IDUyLjQ4NzIgMTMuNTZDNTIuMjg0NSAxMy4zNzMzIDUyLjAwNDUgMTMuMjggNTEuNjQ3MiAxMy4yOEg1MC4zNjcyVjEyLjU2SDUxLjY1NTJDNTIuMDgxOCAxMi41NiA1Mi40NDcyIDEyLjYzMiA1Mi43NTEyIDEyLjc3NkM1My4wNjA1IDEyLjkxNDcgNTMuMjk3OCAxMy4xMTQ3IDUzLjQ2MzIgMTMuMzc2QzUzLjYyODUgMTMuNjMyIDUzLjcxMTIgMTMuOTQ0IDUzLjcxMTIgMTQuMzEyQzUzLjcxMTIgMTQuODcyIDUzLjUyNDUgMTUuMzA2NyA1My4xNTEyIDE1LjYxNkM1Mi43ODMyIDE1LjkyIDUyLjI4OTggMTYuMDcyIDUxLjY3MTIgMTYuMDcyWk01NS4wMDIgMThWMTIuNTZINTUuODk4VjE4SDU1LjAwMlpNNTcuMTIyIDE1LjYzMkg1NS42NVYxNS4wOEg1Ny4wMDJDNTcuMzM4IDE1LjA4IDU3LjU5NCAxNSA1Ny43NyAxNC44NEM1Ny45NTEzIDE0LjY3NDcgNTguMDQyIDE0LjQ1MzMgNTguMDQyIDE0LjE3NkM1OC4wNDIgMTMuOTA0IDU3Ljk1MTMgMTMuNjg4IDU3Ljc3IDEzLjUyOEM1Ny41OTQgMTMuMzYyNyA1Ny4zNDMzIDEzLjI4IDU3LjAxOCAxMy4yOEg1NS42NVYxMi41Nkg1Ny4wNDJDNTcuNjI4NiAxMi41NiA1OC4wOTUzIDEyLjcwMTMgNTguNDQyIDEyLjk4NEM1OC43ODg2IDEzLjI2MTMgNTguOTYyIDEzLjY0MjcgNTguOTYyIDE0LjEyOEM1OC45NjIgMTQuNjE4NyA1OC43OTQgMTQuOTkyIDU4LjQ1OCAxNS4yNDhDNTguMTI3MyAxNS41MDQgNTcuNjgyIDE1LjYzMiA1Ny4xMjIgMTUuNjMyWk01OC4yNzQgMThMNTcuOTQ2IDE2LjU0NEM1Ny44OTggMTYuMzM2IDU3LjgzNCAxNi4xNzg3IDU3Ljc1NCAxNi4wNzJDNTcuNjc5MyAxNS45NjUzIDU3LjU3OCAxNS44OTMzIDU3LjQ1IDE1Ljg1NkM1Ny4zMjIgMTUuODE4NyA1Ny4xNTkzIDE1LjggNTYuOTYyIDE1LjhINTUuODAyVjE1LjIyNEg1Ny4wOUM1Ny40NTI2IDE1LjIyNCA1Ny43NDYgMTUuMjU4NyA1Ny45NyAxNS4zMjhDNTguMTk5MyAxNS4zOTIgNTguMzc4IDE1LjUwNjcgNTguNTA2IDE1LjY3MkM1OC42MzQgMTUuODM3MyA1OC43MzUzIDE2LjA2OTMgNTguODEgMTYuMzY4TDU5LjIxOCAxOEg1OC4yNzRaTTYyLjg2NSAxOC4xMDRDNjIuMzI2NCAxOC4xMDQgNjEuODU5NyAxNy45OTIgNjEuNDY1IDE3Ljc2OEM2MS4wNzU3IDE3LjUzODcgNjAuNzc0NCAxNy4yMTMzIDYwLjU2MSAxNi43OTJDNjAuMzUzIDE2LjM3MDcgNjAuMjQ5IDE1Ljg2OTMgNjAuMjQ5IDE1LjI4OEM2MC4yNDkgMTQuNzA2NyA2MC4zNTMgMTQuMjA1MyA2MC41NjEgMTMuNzg0QzYwLjc3NDQgMTMuMzU3MyA2MS4wNzU3IDEzLjAyOTMgNjEuNDY1IDEyLjhDNjEuODU5NyAxMi41NzA3IDYyLjMyNjQgMTIuNDU2IDYyLjg2NSAxMi40NTZDNjMuMzk4NCAxMi40NTYgNjMuODU5NyAxMi41NzA3IDY0LjI0OSAxMi44QzY0LjY0MzcgMTMuMDI5MyA2NC45NDUgMTMuMzU3MyA2NS4xNTMgMTMuNzg0QzY1LjM2NjQgMTQuMjA1MyA2NS40NzMgMTQuNzA2NyA2NS40NzMgMTUuMjg4QzY1LjQ3MyAxNS44NjkzIDY1LjM2NjQgMTYuMzcwNyA2NS4xNTMgMTYuNzkyQzY0Ljk0NSAxNy4yMTMzIDY0LjY0MzcgMTcuNTM4NyA2NC4yNDkgMTcuNzY4QzYzLjg1OTcgMTcuOTkyIDYzLjM5ODQgMTguMTA0IDYyLjg2NSAxOC4xMDRaTTYyLjg2NSAxNy4zNTJDNjMuMjE3IDE3LjM1MiA2My41MTg0IDE3LjI2OTMgNjMuNzY5IDE3LjEwNEM2NC4wMjUgMTYuOTMzMyA2NC4yMTk3IDE2LjY5NiA2NC4zNTMgMTYuMzkyQzY0LjQ5MTcgMTYuMDgyNyA2NC41NjEgMTUuNzE0NyA2NC41NjEgMTUuMjg4QzY0LjU2MSAxNC44NTYgNjQuNDkxNyAxNC40ODUzIDY0LjM1MyAxNC4xNzZDNjQuMjE5NyAxMy44NjY3IDY0LjAyNSAxMy42MjkzIDYzLjc2OSAxMy40NjRDNjMuNTE4NCAxMy4yOTMzIDYzLjIxNyAxMy4yMDggNjIuODY1IDEzLjIwOEM2Mi41MDc3IDEzLjIwOCA2Mi4yMDEgMTMuMjkzMyA2MS45NDUgMTMuNDY0QzYxLjY5NDQgMTMuNjI5MyA2MS40OTk3IDEzLjg2NjcgNjEuMzYxIDE0LjE3NkM2MS4yMjc3IDE0LjQ4NTMgNjEuMTYxIDE0Ljg1NiA2MS4xNjEgMTUuMjg4QzYxLjE2MSAxNS43MTQ3IDYxLjIyNzcgMTYuMDgyNyA2MS4zNjEgMTYuMzkyQzYxLjQ5OTcgMTYuNjk2IDYxLjY5NDQgMTYuOTMzMyA2MS45NDUgMTcuMTA0QzYyLjIwMSAxNy4yNjkzIDYyLjUwNzcgMTcuMzUyIDYyLjg2NSAxNy4zNTJaIiBmaWxsPSIjNTY5RDFBIi8+Cjwvc3ZnPgo=';
$title = esc_html__( 'Treweler Pro', 'treweler' );
$description = twerGetGoToProMessage();
$link = [
  'title' => esc_html__( 'Upgrade Now', 'treweler' ),
  'url'   => esc_url( 'https://treweler.com/' )
];
?>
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
                                <a class="nav-item nav-link active" id="twer-nav-general-tab" data-toggle="tab"
                                   href="#twer-nav-general" role="tab" aria-controls="twer-nav-general"
                                   aria-selected="true"><?php echo esc_html__( 'General', 'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-categories-tab" data-toggle="tab"
                                   href="#twer-nav-categories" role="tab" aria-controls="twer-nav-categories"
                                   aria-selected="true"><?php echo esc_html__( 'Categories', 'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-controls-tab" data-toggle="tab"
                                   href="#twer-nav-controls" role="tab" aria-controls="twer-nav-controls"
                                   aria-selected="true"><?php echo esc_html__( 'Controls', 'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-attribution-tab" data-toggle="tab"
                                   href="#twer-nav-attribution" role="tab" aria-controls="twer-nav-attribution"
                                   aria-selected="false"><?php echo esc_html__( 'Attribution', 'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-clusters-tab" data-toggle="tab"
                                   href="#twer-nav-clusters" role="tab" aria-controls="twer-nav-clusters"
                                   aria-selected="false"><?php echo esc_html__( 'Clustering', 'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-lang-tab" data-toggle="tab"
                                   href="#twer-nav-lang" role="tab" aria-controls="twer-nav-lang"
                                   aria-selected="false"><?php echo esc_html__( 'Languages', 'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-widgets-tab" data-toggle="tab"
                                   href="#twer-nav-widgets" role="tab" aria-controls="twer-nav-widgets"
                                   aria-selected="false"><?php echo esc_html__( 'Information Widgets',
                                    'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-camera-tab" data-toggle="tab"
                                   href="#twer-nav-camera" role="tab" aria-controls="twer-nav-camera"
                                   aria-selected="false"><?php echo esc_html__( 'Pitch & Bearing',
                                    'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-restrict-panning-tab" data-toggle="tab"
                                   href="#twer-nav-restrict-panning" role="tab" aria-controls="twer-nav-restrict-panning"
                                   aria-selected="false"><?php echo esc_html__( 'Restrict Panning', 'treweler' ); ?></a>
                                <a class="nav-item nav-link" id="twer-nav-preloader-tab" data-toggle="tab"
                                   href="#twer-nav-preloader" role="tab" aria-controls="twer-nav-preloader"
                                   aria-selected="false"><?php echo esc_html__( 'Preloader',
                                    'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-tour-tab" data-toggle="tab"
                                   href="#twer-nav-tour" role="tab" aria-controls="twer-nav-tour"
                                   aria-selected="false"><?php echo esc_html__( 'Tour',
                                    'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-store-locator-tab" data-toggle="tab"
                                   href="#twer-nav-store-locator" role="tab" aria-controls="twer-nav-store-locator"
                                   aria-selected="false"><?php echo esc_html__( 'Store Locator', 'treweler' ); ?></a>
                                <a class="nav-item nav-link twer-is-pro-field" id="twer-nav-boundaries-tab" data-toggle="tab"
                                   href="#twer-nav-boundaries" role="tab" aria-controls="twer-nav-boundaries"
                                   aria-selected="false"><?php echo esc_html__( 'Boundaries', 'treweler' ); ?></a>
                            </div>
                        </nav>
                    </div>
                    <div class="col-md-9 col-lg-9 col-xl-10 pl-md-0">
                        <div class="tab-content" id="twer-Nav-tabContent">
                            <div class="tab-pane fade show active" id="twer-nav-general" role="tabpanel"
                                 aria-labelledby="twer-nav-general-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>


                                        <tr class="section-map-info">
                                            <th>
                                                <label for="treweler_map_projection">
                                                  <?php echo esc_html__( 'Map Projection', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="twer-form-group twer-form-group--select">
                                                    <select class="large-select"
                                                            name="_treweler_map_projection"
                                                            id="treweler_map_projection">
<option value="mercator" <?php echo ( $projection === 'mercator' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Mercator', 'treweler' ); ?></option>
<option value="globe" <?php echo ( $projection === 'globe' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Globe', 'treweler' ); ?></option>
<option value="equirectangular" <?php echo ( $projection === 'equirectangular' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Equirectangular', 'treweler' ); ?></option>
<option value="lambertConformalConic" <?php echo ( $projection === 'lambertConformalConic' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Lambert Conformal Conic', 'treweler' ); ?></option>
<option value="albers" <?php echo ( $projection === 'albers' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Albers', 'treweler' ); ?></option>
<option value="winkelTripel" <?php echo ( $projection === 'winkelTripel' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Winkel Tripel', 'treweler' ); ?></option>
<option value="naturalEarth" <?php echo ( $projection === 'naturalEarth' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Natural Earth', 'treweler' ); ?></option>
<option value="equalEarth" <?php echo ( $projection === 'equalEarth' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Equal Earth', 'treweler' ); ?></option>

                                                    </select>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>
                                                <label for="show-map-desc">
                                                  <?php echo esc_html__( 'Show Map Description', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                              <?php
                                              $desc_checked = in_array( 'show_map_desc',
                                                isset( $meta_data->show_map_desc ) ? (array) $meta_data->show_map_desc : [] );
                                              ?>
                                                <div class="twer-form-group twer-form-group--checkbox">
                                                    <input type="hidden" name="<?php printf('%s',  $prefix . 'show_map_desc'); ?>"
                                                           value="">
                                                    <label for="show-map-desc" class="twer-switcher">
                                                        <input id="show-map-desc" type="checkbox"
                                                               name="<?php printf('%s',  $prefix . 'show_map_desc'); ?>[]"
                                                               value="show_map_desc" <?php checked( $desc_checked ); ?>>
                                                        <div class="twer-switcher__slider"></div>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="section-map-info row-block">
                                          <?php
                                          $map_name_font_size = $meta_data->map_name_font_size ?? '';
                                          $map_name_font_weight = $meta_data->map_name_font_weight ?? '400';
                                          $map_desc_font_size = $meta_data->map_desc_font_size ?? '';
                                          $map_desc_font_weight = $meta_data->map_desc_font_weight ?? '400';
                                          //
                                          //											$font_weight_mapping = [
                                          //												'100' => 'Thin',
                                          //												'200' => 'Extra Light',
                                          //												'300' => 'Light',
                                          //												'400' => 'Regular',
                                          //												'600' => 'Semi Bold',
                                          //												'700' => 'Bold',
                                          //												'800' => 'Extra Bold',
                                          //												'900' => 'Black',
                                          //											];

                                          ?>
                                            <th>
                                                <label for="treweler_mapbox_access_token">
                                                  <?php echo esc_html__( 'Map Name', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="row">
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <input type="text" name="_treweler_map_details_name"
                                                                   id="map_name"
                                                                   class="large-text"
                                                                   value="<?php echo esc_attr( htmlspecialchars( $name ) ) ?>">
                                                        </div>
                                                    </div>
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <div class="map-text-color" id="map-text-color-name">
                                                    <span class="color-holder"
                                                          style="background-color:<?php echo esc_attr( $name_color ); ?>;"></span>
                                                                <input type="button" id="text-name-color-picker-btn"
                                                                       class="text-color-picker-btn"
                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                         'treweler' ); ?>">
                                                            </div>
                                                            <div class="color-picker-text-name"
                                                                 acp-color="<?php echo esc_attr( $name_color ); ?>"
                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                 acp-show-rgb="no"
                                                                 acp-show-hsl="no"
                                                                 acp-palette-editable>
                                                            </div>
                                                            <input type="hidden" name="_treweler_map_details_name_color"
                                                                   class="input-color" id="map_name_color"
                                                                   value="<?php echo esc_attr( $name_color ); ?>">
                                                            <input type="hidden" name="addCustomColor" id="addCustomColor" value="<?php echo esc_attr( $custom_color ); ?>"/>
                                                        </div>
                                                    </div>
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <!-- Font Size -->
                                                            <div class="twer-form-group twer-form-group--text twer-form-group--small twer-form-group--append">
                                                                <input type="number"
                                                                       min="2"
                                                                       max="100"
                                                                       id="map-name-font-size"
                                                                       name="_treweler_map_name_font_size"
                                                                       class="large-text"
                                                                       value="<?php echo esc_attr( $map_name_font_size ) ?>"
                                                                       placeholder="15">
                                                                <div class="twer-form-group-append">
                                                                    <span class="twer-form-group-append__text">px</span>
                                                                </div>
                                                            </div>
                                                            <!-- End Font Size -->
                                                        </div>
                                                    </div>

                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <!-- Font Weight -->
                                                            <div class="twer-form-group twer-form-group--select">
                                                                <select class="large-select"
                                                                        name="_treweler_map_name_font_weight"
                                                                        id="map_name_font_weight">

                                                                    <option value="100" <?php echo ( $map_name_font_weight === '100' ) ? 'selected' : '' ?>>
                                                                        Thin 100
                                                                    </option>
                                                                    <option value="200" <?php echo ( $map_name_font_weight === '200' ) ? 'selected' : '' ?>>
                                                                        Extra Light 200
                                                                    </option>
                                                                    <option value="300" <?php echo ( $map_name_font_weight === '300' ) ? 'selected' : '' ?>>
                                                                        Light 300
                                                                    </option>
                                                                    <option value="400" <?php echo ( $map_name_font_weight === '400' ) ? 'selected' : '' ?>>
                                                                        Regular 400
                                                                    </option>
                                                                    <option value="500" <?php echo ( $map_name_font_weight === '500' ) ? 'selected' : '' ?>>
                                                                        Medium 500
                                                                    </option>
                                                                    <option value="600" <?php echo ( $map_name_font_weight === '600' ) ? 'selected' : '' ?>>
                                                                        Semi Bold 600
                                                                    </option>
                                                                    <option value="700" <?php echo ( $map_name_font_weight === '700' ) ? 'selected' : '' ?>>
                                                                        Bold 700
                                                                    </option>
                                                                    <option value="800" <?php echo ( $map_name_font_weight === '800' ) ? 'selected' : '' ?>>
                                                                        Extra Bold 800
                                                                    </option>
                                                                    <option value="900" <?php echo ( $map_name_font_weight === '900' ) ? 'selected' : '' ?>>
                                                                        Black 900
                                                                    </option>

                                                                </select>
                                                            </div>
                                                            <!-- End Font Weight -->
                                                        </div>
                                                    </div>
                                                </div>


                                            </td>
                                        </tr>


                                        <tr class="section-map-info row-block">

                                            <th>
                                                <label for="treweler_mapbox_access_token">
                                                  <?php echo esc_html__( 'Map Description', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="row">
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <input type="text" name="_treweler_map_details_description"
                                                                   id="map_description" class="large-text"
                                                                   value="<?php echo esc_attr( htmlspecialchars( $desc ) ) ?>">
                                                        </div>
                                                    </div>
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <div class="map-text-color" id="map-text-color-descr">
                                                    <span class="color-holder"
                                                          style="background-color:<?php echo esc_attr( $desc_color ); ?>;"></span>
                                                                <input type="button" id="text-descr-color-picker-btn"
                                                                       class="text-color-picker-btn"
                                                                       value="<?php echo esc_attr__( 'Select Color',
                                                                         'treweler' ); ?>">
                                                            </div>
                                                            <div class="color-picker-text-descr"
                                                                 acp-color="<?php echo esc_attr( $desc_color ); ?>"
                                                                 acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                 default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                 acp-show-rgb="no"
                                                                 acp-show-hsl="no"
                                                                 acp-palette-editable>
                                                            </div>
                                                            <input type="hidden"
                                                                   name="_treweler_map_details_description_color"
                                                                   class="input-color" id="map_description_color"
                                                                   value="<?php echo esc_attr( $desc_color ); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <!-- Font Size -->
                                                            <div class="twer-form-group twer-form-group--text twer-form-group--small twer-form-group--append">
                                                                <input type="number"
                                                                       min="2"
                                                                       max="100"
                                                                       id="map-name-font-size"
                                                                       name="_treweler_map_desc_font_size"
                                                                       class="large-text"
                                                                       value="<?php echo esc_attr( $map_desc_font_size ) ?>"
                                                                       placeholder="12">
                                                                <div class="twer-form-group-append">
                                                                    <span class="twer-form-group-append__text">px</span>
                                                                </div>
                                                            </div>
                                                            <!-- End Font Size -->
                                                        </div>
                                                    </div>

                                                    <div class="t-col">
                                                        <div class="field-wrapper">
                                                            <!-- Font Weight -->
                                                            <div class="twer-form-group twer-form-group--select">
                                                                <select class="large-select"
                                                                        name="_treweler_map_desc_font_weight"
                                                                        id="map_desc_font_weight">

                                                                    <option value="100" <?php echo ( $map_desc_font_weight === '100' ) ? 'selected' : '' ?>>
                                                                        Thin 100
                                                                    </option>
                                                                    <option value="200" <?php echo ( $map_desc_font_weight === '200' ) ? 'selected' : '' ?>>
                                                                        Extra Light 200
                                                                    </option>
                                                                    <option value="300" <?php echo ( $map_desc_font_weight === '300' ) ? 'selected' : '' ?>>
                                                                        Light 300
                                                                    </option>
                                                                    <option value="400" <?php echo ( $map_desc_font_weight === '400' ) ? 'selected' : '' ?>>
                                                                        Regular 400
                                                                    </option>
                                                                    <option value="500" <?php echo ( $map_desc_font_weight === '500' ) ? 'selected' : '' ?>>
                                                                        Medium 500
                                                                    </option>
                                                                    <option value="600" <?php echo ( $map_desc_font_weight === '600' ) ? 'selected' : '' ?>>
                                                                        Semi Bold 600
                                                                    </option>
                                                                    <option value="700" <?php echo ( $map_desc_font_weight === '700' ) ? 'selected' : '' ?>>
                                                                        Bold 700
                                                                    </option>
                                                                    <option value="800" <?php echo ( $map_desc_font_weight === '800' ) ? 'selected' : '' ?>>
                                                                        Extra Bold 800
                                                                    </option>
                                                                    <option value="900" <?php echo ( $map_desc_font_weight === '900' ) ? 'selected' : '' ?>>
                                                                        Black 900
                                                                    </option>

                                                                </select>
                                                            </div>
                                                            <!-- End Font Weight -->
                                                        </div>
                                                    </div>
                                                </div>


                                            </td>
                                        </tr>

                                        <tr class="section-map-info">
                                            <th>
                                                <label for="treweler_mapbox_access_token">
                                                  <?php echo esc_html__( 'Position', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="twer-form-group twer-form-group--select">
                                                    <select class="large-select"
                                                            name="_treweler_map_details_position"
                                                            id="descr_position">
                                                        <option value="top_left" <?php echo ( $position == 'top_left' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Top Left',
                                                            'treweler' ); ?></option>
                                                        <option value="top_right" <?php echo ( $position == 'top_right' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Top Right',
                                                            'treweler' ); ?></option>
                                                        <option value="bottom_left" <?php echo ( $position == 'bottom_left' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Bottom Left',
                                                            'treweler' ); ?></option>
                                                        <option value="bottom_right" <?php echo ( $position == 'bottom_right' ) ? 'selected' : '' ?>><?php echo esc_html__( 'Bottom Right',
                                                            'treweler' ); ?></option>
                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="section-map-info">
                                            <th>
                                                <label for="map-main-logo">
                                                  <?php echo esc_html__( 'Map Logo', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>


                                                <div class="twer-attach js-twer-attach-wrap">

                                                    <div class="twer-attach__thumb js-twer-attach-thumb">
                                                      <?php

                                                      $map_logo = isset( $meta_data->map_main_logo ) ? $meta_data->map_main_logo : '';
                                                      if ( is_numeric( $map_logo ) ) {
                                                        $attachment = wp_get_attachment_image_src( $map_logo, 'full' );
                                                        $attachment = isset( $attachment[0] ) ? $attachment[0] : $map_logo;
                                                      } else {
                                                        $attachment = $map_logo;
                                                      }

                                                      if ( ! empty( $map_logo ) ) { ?>
                                                          <img src="<?php echo esc_url( $attachment ); ?>" alt="">
                                                      <?php } ?>
                                                        <button type="button"
                                                                id="<?php echo esc_attr( 'map-main-logo' ); ?>"
                                                                style="<?php echo ! empty( $map_logo ) ? 'display:none;' : 'display:block'; ?>"
                                                                class="twer-attach__add-media js-twer-attach-add">
                                                          <?php echo esc_html__( 'Select Image',
                                                            'treweler' ); ?>
                                                        </button>

                                                        <input type="hidden"
                                                               name="<?php echo esc_attr( $prefix . 'map_main_logo' ); ?>"
                                                               value="<?php echo esc_attr( $map_logo ); ?>">
                                                    </div>

                                                    <div class="twer-attach__actions js-twer-attach-actions"
                                                         style="<?php echo ! empty( $map_logo ) ? 'display:block;' : 'display:none'; ?>">
                                                        <button type="button"
                                                                class="button js-twer-attach-remove"><?php echo esc_html__( 'Remove',
                                                            'treweler' ); ?></button>
                                                        <button type="button"
                                                                class="button js-twer-attach-add"><?php echo esc_html__( 'Change image',
                                                            'treweler' ); ?></button>
                                                    </div>
                                                </div>


                                            </td>
                                        </tr>


                                        <tr class="section-map-info">
                                            <th>
                                                <label for="treweler_mapbox_logo-size">
                                                  <?php echo esc_html__( 'Logo Size', 'treweler' ); ?>
                                                </label>
                                            </th>
                                            <td>
                                                <div class="twer-form-group twer-form-group--text twer-form-group--small twer-form-group--append">
                                                    <input type="text" id="treweler_mapbox_logo-size" name="_treweler_map_details_logo_size" class="large-text" value="<?php echo esc_attr( $logoSize ); ?>" placeholder="40">
                                                    <div class="twer-form-group-append">
                                                        <span class="twer-form-group-append__text">px</span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>


                                        <?php

                                        $logo_url = get_post_meta( $post_id, '_treweler_map_logo_url', true );
                                        $logo_target = get_post_meta( $post_id, '_treweler_map_logo_target', true );
                                        if ( is_array( $logo_target ) ) {
                                          $logo_target = $logo_target[0];
                                        }


                                        ?>
                                        <tr class="twer-tr-toggle">
                                            <th class="th-treweler-popup-button">
                                                <label for="treweler-popup-button"><?php echo esc_html__( 'Link', 'treweler' ); ?></label>
                                            </th>
                                            <td>
                                                <div class="twer-group-elements">
                                                    <div class="row">

                                                        <div class="col-fixed col-fixed--260">
                                                            <label for="treweler-map-logo-url"><?php echo esc_html__( 'URL', 'treweler' ); ?></label>
                                                            <div class="twer-form-group twer-form-group--text ">
                                                                <input type="url" id="treweler-map-logo-url" name="_treweler_map_logo_url" class="large-text" value="<?php echo esc_url( $logo_url ); ?>">
                                                            </div>


                                                        </div>

                                                        <div class="col-fixed">
                                                            <label for="treweler-map-logo-target"><?php echo esc_html__( 'Open in new tab', 'treweler' ); ?></label>
                                                            <input type="hidden" name="_treweler_map_logo_target" value="">
                                                            <label for="treweler-map-logo-target" class="twer-switcher">
                                                                <input type="checkbox" <?php checked( $logo_target, 'target' ); ?> name="_treweler_map_logo_target[]" id="treweler-map-logo-target" value="target">
                                                                <div class="twer-switcher__slider"></div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="twer-nav-categories" role="tabpanel" aria-labelledby="twer-nav-categories-tab"><?php printf('%s',  $goToProMessage); ?></div>


                            <div class="tab-pane fade" id="twer-nav-controls" role="tabpanel"
                                 aria-labelledby="twer-nav-controls-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">

                                        <tbody>
                                        <?php foreach ( $fields_controls as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                          ?>
                                            <tr class="section-<?php echo esc_attr( $element_id ); ?>">
                                                <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                    <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                </th>
                                                <td>
                                                  <?php if ( 'select' === $field['type'] ) { ?>
                                                      <div class="twer-form-group twer-form-group--select">
                                                          <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                  class="large-select"
                                                                  id="<?php echo esc_attr( $element_id ); ?>">
                                                            <?php foreach ( $field['value'] as $data ) { ?>
                                                                <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                            <?php } ?>
                                                          </select>
                                                      </div>
                                                  <?php } elseif ( 'number-v2' === $field['type'] ) {
                                                    $num_value = $field['value']['current'] ?? '';
                                                    $num_min = $field['value']['min'] ?? '';
                                                    $num_max = $field['value']['max'] ?? '';
                                                    $num_step = $field['value']['step'] ?? '';
                                                    ?>
                                                      <div class="twer-form-group twer-form-group--text">
                                                          <input type="number"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 value="<?php echo esc_attr( $num_value ) ?>"
                                                                 step="<?php echo esc_attr( $num_step ); ?>"
                                                                 min="<?php echo esc_attr( $num_min ); ?>"
                                                                 max="<?php echo esc_attr( $num_max ); ?>"
                                                                 class="large-text" style="width: 90px">
                                                      </div>

                                                  <?php } elseif ( 'range' === $field['type'] ) {

                                                    $range_value = isset( $field['value']['current'] ) ? $field['value']['current'] : '';
                                                    $range_min = isset( $field['value']['min'] ) ? $field['value']['min'] : '';
                                                    $range_max = isset( $field['value']['max'] ) ? $field['value']['max'] : '';
                                                    $range_step = isset( $field['value']['step'] ) ? $field['value']['step'] : '';
                                                    ?>
                                                      <div class="twer-range js-twer-range">
                                                          <input type="range"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>-range"
                                                                 class="large-text js-zoom-range" data-id="range"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                          <input type="number"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 data-id="range-input"
                                                                 class="large-text js-zoom-range-input"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                        <?php if ( ! empty( $field['help'] ) ) { ?>
                                                            <a href="#" class="twer-help-tooltip"
                                                               data-toggle="tooltip"
                                                               title="<?php echo esc_attr( $field['help'] ); ?>"><span
                                                                        class="dashicons dashicons-editor-help"></span></a>
                                                        <?php } ?>
                                                      </div>
                                                  <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                      <input type="hidden"
                                                             name="<?php echo esc_attr( $field['name'] ); ?>"
                                                             value="">
                                                    <?php foreach ( $field['value'] as $data ) { ?>
                                                          <label for="<?php echo esc_attr( $element_id ) ?>"
                                                                 class="twer-switcher">
                                                              <input type="checkbox"
                                                                     name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                     id="<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                              <div class="twer-switcher__slider"></div>
                                                          </label>
                                                    <?php } ?>
                                                  <?php } elseif ( 'colorpicker' === $field['type'] ) { ?>
                                                      <div class="js-twer-color-picker-wrap twer-color-picker-wrap">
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
                                                                 class="input-color"
                                                                 value="<?php echo esc_attr( $field['value'] ) ?>">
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

                                                              $group_class = isset( $field_group['class'] ) ? $field_group['class'] : 'col-fixed';

                                                              ?>
                                                                <div class="<?php printf('%s', 'colorpicker' === $field_group['type'] ? 'col-simple' : $group_class); ?>">
                                                                  <?php if ( ! empty( $field_group['label'] ) ) { ?>
                                                                      <label for="<?php echo esc_attr( $element_id_group ); ?>"><?php echo esc_attr( $field_group['label'] ); ?></label>
                                                                  <?php } ?>
                                                                  <?php if ( 'text' === $field_group['type'] || 'url' === $field_group['type'] ) { ?>
                                                                      <div class="twer-form-group twer-form-group--text <?php echo esc_attr( implode( ' ', $field_class ) ); ?>">
                                                                          <input type="<?php echo esc_attr( $field_group['type'] ); ?>"
                                                                                 id="<?php echo esc_attr( $element_id_group ); ?>"
                                                                                 name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                                 class="large-text"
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
                                                                                  id="<?php echo esc_attr( $element_id_group ); ?>">
                                                                            <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                                <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                                            <?php } ?>
                                                                          </select>
                                                                      </div>


                                                                  <?php } elseif ( 'colorpicker' === $field_group['type'] ) { ?>
                                                                      <div class="js-twer-color-picker-wrap twer-color-picker-wrap">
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
                                                                                 class="input-color"
                                                                                 value="<?php echo esc_attr( $field_group['value'] ) ?>">
                                                                      </div>
                                                                  <?php } elseif ( 'checkbox' === $field_group['type'] ) { ?>
                                                                      <input type="hidden"
                                                                             name="<?php echo esc_attr( $field_group['name'] ); ?>"
                                                                             value="">
                                                                    <?php foreach ( $field_group['value'] as $data ) { ?>
                                                                          <label for="<?php echo esc_attr( $element_id_group ) ?>"
                                                                                 class="twer-switcher">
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
                                                  <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>


                                    </table>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="twer-nav-attribution" role="tabpanel"
                                 aria-labelledby="twer-nav-attribution-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>
                                        <?php foreach ( $fields_attribution as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                          ?>
                                            <tr>
                                                <th>
                                                    <label for="<?php echo esc_attr( $field['id'] ); ?>">
                                                      <?php echo esc_html( $field['label'] ); ?>
                                                    </label>
                                                </th>
                                                <td>
                                                  <?php if ( 'select' === $field['type'] ) { ?>
                                                      <div class="twer-form-group twer-form-group--select">
                                                          <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                  id="<?php echo esc_attr( $field['id'] ); ?>"
                                                                  class="large-select">
                                                            <?php foreach ( $field['value'] as $value => $data ) { ?>
                                                                <option value="<?php echo esc_attr( $value ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['title'] ); ?></option>
                                                            <?php } ?>
                                                          </select>
                                                      </div>
                                                  <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                      <input type="hidden"
                                                             name="<?php echo esc_attr( $field['name'] ); ?>"
                                                             value="">
                                                    <?php foreach ( $field['value'] as $value => $data ) { ?>
                                                          <label class="twer-switcher">
                                                              <input type="checkbox"
                                                                     name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                     id="<?php echo esc_attr( $field['id'] ); ?>"
                                                                     value="<?php echo esc_attr( $value ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['title'] ); ?>
                                                              <div class="twer-switcher__slider"></div>
                                                          </label>
                                                    <?php } ?>
                                                  <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="twer-nav-clusters" role="tabpanel" aria-labelledby="twer-nav-clusters-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <div class="tab-pane fade" id="twer-nav-lang" role="tabpanel"
                                 aria-labelledby="twer-nav-lang-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>
                                        <?php foreach ( $fields_languanges as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                          ?>
                                            <tr class="section-<?php echo esc_attr( $element_id ); ?>">
                                                <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                    <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                </th>
                                                <td>
                                                    <div class="twer-form-group twer-form-group--select twer-form-group--select-group">
                                                        <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                class="large-select"
                                                                id="<?php echo esc_attr( $element_id ); ?>">
                                                          <?php foreach ( $field['value'] as $data ) { ?>
                                                              <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                          <?php } ?>
                                                        </select>
                                                      <?php if ( ! empty( $field['help'] ) ) { ?>
                                                          <a href="#" class="twer-help-tooltip"
                                                             data-toggle="tooltip"
                                                             title="<?php echo esc_attr( $field['help'] ); ?>"><span
                                                                      class="dashicons dashicons-editor-help"></span></a>
                                                      <?php } ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="twer-nav-widgets" role="tabpanel" aria-labelledby="twer-nav-widgets-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <div class="tab-pane fade" id="twer-nav-camera" role="tabpanel"
                                 aria-labelledby="twer-nav-camera-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>
                                        <?php foreach ( $fields_camera as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                          ?>
                                            <tr class="section-<?php echo esc_attr( $element_id ); ?>">
                                                <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                    <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                </th>
                                                <td>
                                                  <?php if ( 'select' === $field['type'] ) { ?>
                                                      <div class="twer-form-group twer-form-group--select">
                                                          <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                  class="large-select"
                                                                  id="<?php echo esc_attr( $element_id ); ?>">
                                                            <?php foreach ( $field['value'] as $data ) { ?>
                                                                <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                            <?php } ?>
                                                          </select>
                                                      </div>
                                                  <?php } elseif ( 'number-v2' === $field['type'] ) {
                                                    $num_value = $field['value']['current'] ?? '';
                                                    $num_min = $field['value']['min'] ?? '';
                                                    $num_max = $field['value']['max'] ?? '';
                                                    $num_step = $field['value']['step'] ?? '';
                                                    ?>
                                                      <div class="twer-form-group twer-form-group--text">
                                                          <input type="number"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 value="<?php echo esc_attr( $num_value ) ?>"
                                                                 step="<?php echo esc_attr( $num_step ); ?>"
                                                                 min="<?php echo esc_attr( $num_min ); ?>"
                                                                 max="<?php echo esc_attr( $num_max ); ?>"
                                                                 class="large-text" style="width: 90px">
                                                      </div>
                                                  <?php } elseif ( 'multirange' === $field['type'] ) { ?>
                                                      <div class="multirange-wrapper">
                                                        <?php
                                                        $name = $field['fields'][0]['name'] ?? '';
                                                        $num_value = $field['fields'][0]['value']['current'] ?? '';
                                                        $num_min = $field['fields'][0]['value']['min'] ?? '';
                                                        $num_max = $field['fields'][0]['value']['max'] ?? '';
                                                        $num_step = $field['fields'][0]['value']['step'] ?? '';

                                                        $name_right = $field['fields'][1]['name'] ?? '';
                                                        $num_right_value = $field['fields'][1]['value']['current'] ?? '';
                                                        $num_right_min = $field['fields'][1]['value']['min'] ?? '';
                                                        $num_right_max = $field['fields'][1]['value']['max'] ?? '';
                                                        $num_right_step = $field['fields'][1]['value']['step'] ?? '';
                                                        ?>
                                                          <p class="multirange">
                                                              <input type="range"
                                                                     step="<?php echo esc_attr( $num_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_max ); ?>"
                                                                     name="<?php echo esc_attr( $name ); ?>"
                                                                     id="range-<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $num_value ); ?>"
                                                                     class="large-text lower-slider"/>
                                                              <input type="range"
                                                                     step="<?php echo esc_attr( $num_right_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_right_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_right_max ); ?>"
                                                                     name="<?php echo esc_attr( $name_right ); ?>"
                                                                     id="range-<?php echo esc_attr( $element_id ); ?>-right"
                                                                     value="<?php echo esc_attr( $num_right_value ); ?>"
                                                                     class="large-text upper-slider"/>
                                                          </p>
                                                          <p class="range-ctrl-label">
                                                              <input type="number"
                                                                     step="<?php echo esc_attr( $num_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_max ); ?>"
                                                                     id="num-<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $num_value ); ?>"
                                                                     class="alighleft"/>
                                                              <input type="number"
                                                                     step="<?php echo esc_attr( $num_right_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_right_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_right_max ); ?>"
                                                                     id="num-<?php echo esc_attr( $element_id ); ?>-right"
                                                                     value="<?php echo esc_attr( $num_right_value ); ?>"
                                                                     class="alignright"/>
                                                          </p>
                                                      </div>
                                                  <?php } elseif ( 'range' === $field['type'] ) {

                                                    $range_value = isset( $field['value']['current'] ) ? $field['value']['current'] : '';
                                                    $range_min = isset( $field['value']['min'] ) ? $field['value']['min'] : '';
                                                    $range_max = isset( $field['value']['max'] ) ? $field['value']['max'] : '';
                                                    $range_step = isset( $field['value']['step'] ) ? $field['value']['step'] : '';
                                                    ?>
                                                      <div class="twer-range js-twer-range">
                                                          <input type="range"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>-range"
                                                                 class="large-text js-zoom-range" data-id="range"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                          <input type="number"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 data-id="range-input"
                                                                 class="large-text js-zoom-range-input"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                        <?php if ( ! empty( $field['help'] ) ) { ?>
                                                            <a href="#" class="twer-help-tooltip"
                                                               data-toggle="tooltip"
                                                               title="<?php echo esc_attr( $field['help'] ); ?>"><span
                                                                        class="dashicons dashicons-editor-help"></span></a>
                                                        <?php } ?>
                                                      </div>
                                                  <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                      <input type="hidden"
                                                             name="<?php echo esc_attr( $field['name'] ); ?>"
                                                             value="">
                                                    <?php foreach ( $field['value'] as $data ) { ?>
                                                          <label for="<?php echo esc_attr( $element_id ) ?>"
                                                                 class="twer-switcher">
                                                              <input type="checkbox"
                                                                     name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                     id="<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                              <div class="twer-switcher__slider"></div>
                                                          </label>
                                                    <?php } ?>
                                                  <?php } elseif ( 'colorpicker' === $field['type'] ) { ?>
                                                      <div class="js-twer-color-picker-wrap twer-color-picker-wrap">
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
                                                                 class="input-color"
                                                                 value="<?php echo esc_attr( $field['value'] ) ?>">
                                                      </div>


                                                  <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="twer-nav-restrict-panning" role="tabpanel" aria-labelledby="twer-nav-restrict-panning-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <div class="tab-pane fade" id="twer-nav-preloader" role="tabpanel"
                                 aria-labelledby="twer-nav-preloader-tab">
                                <div class="table-responsive">
                                    <table class="table twer-table twer-table--cells-2">
                                        <tbody>
                                        <?php foreach ( $fields_preloader as $field ) {
                                          $element_id = trim( str_replace( '_', '-', $field['name'] ), '-' );
                                          ?>
                                            <tr class="section-<?php echo esc_attr( $element_id ); ?>">
                                                <th class="th-<?php echo esc_attr( $element_id ); ?>">
                                                    <label for="<?php echo esc_attr( $element_id ) ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                </th>
                                                <td>
                                                  <?php if ( 'select' === $field['type'] ) { ?>
                                                      <div class="twer-form-group twer-form-group--select">
                                                          <select name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                  class="large-select"
                                                                  id="<?php echo esc_attr( $element_id ); ?>">
                                                            <?php foreach ( $field['value'] as $data ) { ?>
                                                                <option value="<?php echo esc_attr( $data['value'] ) ?>" <?php selected( $data['selected'] ); ?>><?php echo esc_html( $data['label'] ); ?></option>
                                                            <?php } ?>
                                                          </select>
                                                      </div>
                                                  <?php } elseif ( 'number-v2' === $field['type'] ) {
                                                    $num_value = $field['value']['current'] ?? '';
                                                    $num_min = $field['value']['min'] ?? '';
                                                    $num_max = $field['value']['max'] ?? '';
                                                    $num_step = $field['value']['step'] ?? '';
                                                    ?>
                                                      <div class="twer-form-group twer-form-group--text">
                                                          <input type="number"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 value="<?php echo esc_attr( $num_value ) ?>"
                                                                 step="<?php echo esc_attr( $num_step ); ?>"
                                                                 min="<?php echo esc_attr( $num_min ); ?>"
                                                                 max="<?php echo esc_attr( $num_max ); ?>"
                                                                 class="large-text" style="width: 90px">
                                                      </div>
                                                  <?php } elseif ( 'multirange' === $field['type'] ) { ?>
                                                      <div class="multirange-wrapper">
                                                        <?php
                                                        $name = $field['fields'][0]['name'] ?? '';
                                                        $num_value = $field['fields'][0]['value']['current'] ?? '';
                                                        $num_min = $field['fields'][0]['value']['min'] ?? '';
                                                        $num_max = $field['fields'][0]['value']['max'] ?? '';
                                                        $num_step = $field['fields'][0]['value']['step'] ?? '';

                                                        $name_right = $field['fields'][1]['name'] ?? '';
                                                        $num_right_value = $field['fields'][1]['value']['current'] ?? '';
                                                        $num_right_min = $field['fields'][1]['value']['min'] ?? '';
                                                        $num_right_max = $field['fields'][1]['value']['max'] ?? '';
                                                        $num_right_step = $field['fields'][1]['value']['step'] ?? '';
                                                        ?>
                                                          <p class="multirange">
                                                              <input type="range"
                                                                     step="<?php echo esc_attr( $num_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_max ); ?>"
                                                                     name="<?php echo esc_attr( $name ); ?>"
                                                                     id="range-<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $num_value ); ?>"
                                                                     class="large-text lower-slider"/>
                                                              <input type="range"
                                                                     step="<?php echo esc_attr( $num_right_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_right_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_right_max ); ?>"
                                                                     name="<?php echo esc_attr( $name_right ); ?>"
                                                                     id="range-<?php echo esc_attr( $element_id ); ?>-right"
                                                                     value="<?php echo esc_attr( $num_right_value ); ?>"
                                                                     class="large-text upper-slider"/>
                                                          </p>
                                                          <p class="range-ctrl-label">
                                                              <input type="number"
                                                                     step="<?php echo esc_attr( $num_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_max ); ?>"
                                                                     id="num-<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $num_value ); ?>"
                                                                     class="alighleft"/>
                                                              <input type="number"
                                                                     step="<?php echo esc_attr( $num_right_step ); ?>"
                                                                     min="<?php echo esc_attr( $num_right_min ); ?>"
                                                                     max="<?php echo esc_attr( $num_right_max ); ?>"
                                                                     id="num-<?php echo esc_attr( $element_id ); ?>-right"
                                                                     value="<?php echo esc_attr( $num_right_value ); ?>"
                                                                     class="alignright"/>
                                                          </p>
                                                      </div>
                                                  <?php } elseif ( 'range' === $field['type'] ) {

                                                    $range_value = isset( $field['value']['current'] ) ? $field['value']['current'] : '';
                                                    $range_min = isset( $field['value']['min'] ) ? $field['value']['min'] : '';
                                                    $range_max = isset( $field['value']['max'] ) ? $field['value']['max'] : '';
                                                    $range_step = isset( $field['value']['step'] ) ? $field['value']['step'] : '';
                                                    ?>
                                                      <div class="twer-range js-twer-range">
                                                          <input type="range"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>-range"
                                                                 class="large-text js-zoom-range" data-id="range"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                          <input type="number"
                                                                 step="<?php echo esc_attr( $range_step ); ?>"
                                                                 min="<?php echo esc_attr( $range_min ); ?>"
                                                                 max="<?php echo esc_attr( $range_max ); ?>"
                                                                 name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                 id="<?php echo esc_attr( $element_id ); ?>"
                                                                 data-id="range-input"
                                                                 class="large-text js-zoom-range-input"
                                                                 value="<?php echo esc_attr( $range_value ); ?>"/>
                                                        <?php if ( ! empty( $field['help'] ) ) { ?>
                                                            <a href="#" class="twer-help-tooltip"
                                                               data-toggle="tooltip"
                                                               title="<?php echo esc_attr( $field['help'] ); ?>"><span
                                                                        class="dashicons dashicons-editor-help"></span></a>
                                                        <?php } ?>
                                                      </div>
                                                  <?php } elseif ( 'checkbox' === $field['type'] ) { ?>
                                                      <input type="hidden"
                                                             name="<?php echo esc_attr( $field['name'] ); ?>"
                                                             value="">
                                                    <?php foreach ( $field['value'] as $data ) { ?>
                                                          <label for="<?php echo esc_attr( $element_id ) ?>"
                                                                 class="twer-switcher">
                                                              <input type="checkbox"
                                                                     name="<?php echo esc_attr( $field['name'] ); ?>[]"
                                                                     id="<?php echo esc_attr( $element_id ); ?>"
                                                                     value="<?php echo esc_attr( $data['value'] ) ?>" <?php checked( $data['checked'] ); ?>><?php echo esc_html( $data['label'] ); ?>
                                                              <div class="twer-switcher__slider"></div>
                                                          </label>
                                                    <?php } ?>
                                                  <?php } elseif ( 'colorpicker' === $field['type'] ) { ?>
                                                      <div class="js-twer-color-picker-wrap twer-color-picker-wrap">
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
                                                                 class="input-color"
                                                                 value="<?php echo esc_attr( $field['value'] ) ?>">
                                                      </div>


                                                  <?php } elseif ( 'textcolorpicker' === $field['type'] ) { ?>
                                                      <div class="textcolorpicker text-color-picker-left">
                                                          <input type="text"
                                                                 name="<?php echo esc_attr( $field['fields'][0]['name'] ) ?>"
                                                                 id="map_description" class="large-text"
                                                                 value="<?php echo esc_attr( htmlspecialchars( $field['fields'][0]['value'] ) ) ?>">
                                                      </div>
                                                      <div class="textcolorpicker text-color-picker-right">

                                                          <div class="js-twer-color-picker-wrap twer-color-picker-wrap">
                                                              <div class="map-text-color js-twer-color-picker">
                                                                <span class="color-holder"
                                                                      style="background-color:<?php echo esc_attr( $field['fields'][1]['value'] ) ?>;"></span>
                                                                  <input type="button" class="text-color-picker-btn"
                                                                         value="<?php echo esc_attr__( 'Select Color',
                                                                           'treweler' ); ?>">
                                                              </div>
                                                              <!-- .color-picker-text-descr -->
                                                              <div class="js-twer-color-picker-palette twer-color-picker-palette"
                                                                   acp-color="<?php echo esc_attr( $field['fields'][1]['value'] ) ?>"
                                                                   acp-palette="<?php echo esc_attr( $defaultColors . $custom_color ); ?>"
                                                                   default-palette="<?php echo esc_attr( $defaultColors ); ?>"
                                                                   acp-show-rgb="no"
                                                                   acp-show-hsl="no"
                                                                   acp-palette-editable>
                                                              </div>
                                                              <input type="hidden"
                                                                     name="<?php echo esc_attr( $field['fields'][1]['name'] ); ?>"
                                                                     class="input-color"
                                                                     value="<?php echo esc_attr( $field['fields'][1]['value'] ) ?>">
                                                          </div>

                                                      </div>
                                                  <?php } elseif ( 'image' === $field['type'] ) { ?>
                                                      <div class="twer-attach js-twer-attach-wrap">


                                                        <?php


                                                        if ( is_numeric( $field['value'] ) ) {
                                                          $attachment = wp_get_attachment_image_src( $field['value'], 'full' );
                                                          $attachment = isset( $attachment[0] ) ? $attachment[0] : $field['value'];
                                                        } else {
                                                          $attachment = $field['value'];
                                                        }

                                                        ?>

                                                          <div class="twer-attach__thumb js-twer-attach-thumb">
                                                            <?php if ( ! empty( $attachment ) ) { ?>
                                                                <img src="<?php echo esc_url( $attachment ); ?>" alt="">
                                                            <?php } ?>
                                                              <button type="button"
                                                                      id="<?php echo esc_attr( $element_id ); ?>"
                                                                      style="<?php echo ! empty( $attachment ) ? 'display:none;' : 'display:block'; ?>"
                                                                      class="twer-attach__add-media js-twer-attach-add">
                                                                <?php echo esc_html__( 'Select Image',
                                                                  'treweler' ); ?>
                                                              </button>

                                                              <input type="hidden"
                                                                     name="<?php echo esc_attr( $field['name'] ); ?>"
                                                                     value="<?php echo esc_attr( $field['value'] ) ?>">
                                                          </div>

                                                          <div class="twer-attach__actions js-twer-attach-actions"
                                                               style="<?php echo ! empty( $attachment ) ? 'display:block;' : 'display:none'; ?>">
                                                              <button type="button"
                                                                      class="button js-twer-attach-remove"><?php echo esc_html__( 'Remove',
                                                                  'treweler' ); ?></button>
                                                              <button type="button"
                                                                      class="button js-twer-attach-add"><?php echo esc_html__( 'Change image',
                                                                  'treweler' ); ?></button>
                                                          </div>
                                                      </div>
                                                  <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="twer-nav-tour" role="tabpanel" aria-labelledby="twer-nav-tour-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <div class="tab-pane fade" id="twer-nav-store-locator" role="tabpanel" aria-labelledby="twer-nav-store-locator-tab"><?php printf('%s',  $goToProMessage); ?></div>
                            <div class="tab-pane fade" id="twer-nav-boundaries" role="tabpanel" aria-labelledby="twer-nav-boundaries-tab"><?php printf('%s',  $goToProMessage); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
