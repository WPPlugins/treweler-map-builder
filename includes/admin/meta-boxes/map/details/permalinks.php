<?php
function getPermalinksSettings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );

  return [
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_permalink',
      'label' => esc_html__( 'Coordinates and zoom level', 'treweler' ),
      'value' => [
        [
          'type'  => 'checkbox',
          'name'  => 'coordinates_zoom',
          'class' => 'col-fixed col-fixed--90',
          'value' => [
            [
              'label'   => '',
              'checked' => in_array( 'coordinates_zoom',
                isset( $meta_data->map_permalink['coordinates_zoom'] ) ? (array) $meta_data->map_permalink['coordinates_zoom'] : [] ),
              'value'   => 'coordinates_zoom'
            ]
          ]
        ]
      ]
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_permalink',
      'label' => esc_html__( 'Marker ID', 'treweler' ),
      'value' => [
        [
          'type'  => 'checkbox',
          'name'  => 'marker_id',
          'class' => 'col-fixed col-fixed--90',
          'value' => [
            [
              'label'   => '',
              'checked' => in_array( 'marker_id',
                isset( $meta_data->map_permalink['marker_id'] ) ? (array) $meta_data->map_permalink['marker_id'] : [] ),
              'value'   => 'marker_id'
            ]
          ]
        ]
      ]
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_permalink',
      'label' => esc_html__( 'Categories', 'treweler' ),
      'value' => [
        [
          'type'  => 'checkbox',
          'name'  => 'categories',
          'class' => 'col-fixed col-fixed--90',
          'value' => [
            [
              'label'   => '',
              'checked' => in_array( 'categories',
                isset( $meta_data->map_permalink['categories'] ) ? (array) $meta_data->map_permalink['categories'] : [] ),
              'value'   => 'categories'
            ]
          ]
        ]
      ]
    ],
  ];
}
