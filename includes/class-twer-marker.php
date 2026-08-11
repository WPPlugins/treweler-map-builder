<?php
/**
 * Marker
 * Ger Markers constructor.
 *
 * @package Treweler/Classes/Marker
 * @version 1.16
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post types Class.
 */
class TWER_Marker {
  public static function get(int $map_id, array $args = []) {
    $features = twer_get_markers( $map_id, $args );
    return [
      'other'          => [
        'images'                  => empty( $features['circles']['images'] ) ? [] : $features['circles']['images'],
        'has_custom_images_sizes' => $features['circles']['has_custom_images_sizes'] ?? false
      ],
      'html'   => [
        'clustering'   => [
          'type'     => 'FeatureCollection',
          'features' => empty( $features['html']['in_clusters'] ) ? [] : $features['html']['in_clusters']
        ],
        'declustering' => [
          'type'     => 'FeatureCollection',
          'features' => empty( $features['html']['not_clusters'] ) ? [] : $features['html']['not_clusters']
        ],
      ],
      'circles' => [
        'clustering'   => [
          'type'     => 'FeatureCollection',
          'features' => empty( $features['circles']['in_clusters'] ) ? [] : $features['circles']['in_clusters']
        ],
        'declustering' => [
          'type'     => 'FeatureCollection',
          'features' => empty( $features['circles']['not_clusters'] ) ? [] : $features['circles']['not_clusters']
        ],
      ]
    ];
  }
}
