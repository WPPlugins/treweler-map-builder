<?php
function getClusteringSettings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );

  return [
    [
      'type'  => 'checkbox',
      'name'  => $prefix . 'map_enable_clustering',
      'label' => esc_html__( 'Enable Clustering', 'treweler' ),
      'value' => [
        [
          'label'   => '',
          'checked' => in_array( 'map_enable_clustering',
            isset( $meta_data->map_enable_clustering ) ? (array) $meta_data->map_enable_clustering : [ 'map_enable_clustering' ] ),
          'value'   => 'map_enable_clustering'
        ]
      ]
    ],
    [
      'type'        => 'text',
      'name'        => $prefix . 'map_cluster_max_zoom',
      'size'        => 'small',
      'label'       => esc_html__( 'Clustering Max Zoom', 'treweler' ),
      'value'       => isset( $meta_data->map_cluster_max_zoom ) ? $meta_data->map_cluster_max_zoom : '',
      'placeholder' => '14'
    ],
    [
      'type'        => 'text',
      'name'        => $prefix . 'map_cluster_radius',
      'size'        => 'small',
      'label'       => esc_html__( 'Cluster Radius', 'treweler' ),
      'value'       => isset( $meta_data->map_cluster_radius ) ? $meta_data->map_cluster_radius : '',
      'placeholder' => '50'
    ],


  ];
}


function get_clustering_standard_settings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );

  return [
    [
      'type' => 'message',
      'name' => 'message-optimized',
      'message' => __('Used for the following marker styles: Point, Dot, Baloon, Triangle, Custom.', 'treweler')
    ],
    [
      'type'  => 'colorpicker',
      'name'  => $prefix . 'map_cluster_color',
      'id'    => 'twer-map-cluster-color',
      'label' => esc_html__( 'Color', 'treweler' ),
      'value' => isset( $meta_data->map_cluster_color ) ? $meta_data->map_cluster_color : '#4b7715'
    ],
  ];
}


function get_clustering_optimized_settings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );

  return [
    [
      'type' => 'message',
      'name' => 'message-optimized',
      'message' => __('Used for the following marker styles: Dot Optimized, Custom Optimized.', 'treweler')
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_optimized_cluster_marker',
      'label' => esc_html__( 'Background', 'treweler' ),
      'value' => [
        [
          'type'  => 'colorpicker',
          'name'  => 'color',
          'id'    => 'twer-map-cluster-color',
          'value' => isset( $meta_data->map_optimized_cluster_marker['color'] ) ? $meta_data->map_optimized_cluster_marker['color'] : '#4b7715'
        ],
        [
          'type'        => 'text',
          'name'        => 'size',
          'postfix'     => 'px',
          'size'        => 'small',
          'placeholder' => '14',
          'class'       => 'col-fixed col-fixed--130',
          'value'       => isset( $meta_data->map_optimized_cluster_marker['size'] ) ? $meta_data->map_optimized_cluster_marker['size'] : ''
        ],
      ]
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_cluster_border',
      'label' => esc_html__( 'Border', 'treweler' ),
      'value' => [
        [
          'type'  => 'colorpicker',
          'name'  => 'color',
          'id'    => 'twer-map-cluster-border-color',
          'value' => isset( $meta_data->map_cluster_border['color'] ) ? $meta_data->map_cluster_border['color'] : 'rgba(75, 119, 21, 0.2)'
        ],
        [
          'type'        => 'text',
          'name'        => 'size',
          'postfix'     => 'px',
          'size'        => 'small',
          'placeholder' => '8',
          'class'       => 'col-fixed col-fixed--130',
          'value'       => isset( $meta_data->map_cluster_border['size'] ) ? $meta_data->map_cluster_border['size'] : ''
        ],
      ]
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_cluster_font',
      'label' => esc_html__( 'Font', 'treweler' ),
      'value' => [
        [
          'type'  => 'colorpicker',
          'name'  => 'color',
          'id'    => 'twer-map-cluster-font-color',
          'value' => isset( $meta_data->map_cluster_font['color'] ) ? $meta_data->map_cluster_font['color'] : '#fff'
        ],
        [
          'type'        => 'text',
          'name'        => 'size',
          'postfix'     => 'px',
          'size'        => 'small',
          'placeholder' => '10',
          'class'       => 'col-fixed col-fixed--130',
          'value'       => isset( $meta_data->map_cluster_font['size'] ) ? $meta_data->map_cluster_font['size'] : ''
        ],
      ]
    ],

  ];
}
