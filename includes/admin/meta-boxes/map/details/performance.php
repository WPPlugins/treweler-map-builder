<?php
function getPerformanceSettings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );


  $checked_performance_meta = get_post_meta($post_id, '_treweler_map_performance', true);
  $checked_performance_meta_geojson = $checked_performance_meta['geojson'] ?? [];
  $checked_performance = twerGetNormalMetaCheckboxValue($checked_performance_meta_geojson);

  ob_start();

  $stat = get_post_meta( $post_id, '_treweler_generated_geojson_data', true );

  $end_formatted = $stat['end_formatted'] ?? __('Never', 'treweler');


  $live_stat = get_transient( "treweler_generate_geojson_progress_map" . get_the_ID() );

$process = $live_stat['process'] ?? false;
  $percent = $live_stat['percent'] ?? 0;

  $gen_is_active = $process && $percent < 100;

    ?>
      <div class="twer-geojson-generator-box">

          <div class="row align-items-center">
              <div class="col-auto">
                  <button type="button" <?php echo $gen_is_active ? 'disabled' : ''; ?> id="js-twer-run-generate-geojson" class="button button-primary button-large"><?php esc_html_e('Generate GeoJSON Files','treweler'); ?></button>
              </div>
              <div class="col-auto pl-0"><span id="js-twer-generate-geo-spinner" class="spinner m-0 <?php echo $gen_is_active ? 'is-active' : ''; ?>"></span></div>
          </div>



          <div class="twer-geojson-generator-box-wrap <?php echo $gen_is_active ? '' : ' d-none'; ?>">
              <div class="twer-geojson-generator-box-wrap-row">
                  <div class="twer-geojson-generator-box-wrap-col--1">
                      <div class="progress">
                          <div id="js-twer-twer-progressbar-geojson" class="progress-bar bg-success" role="progressbar" style="width: <?php echo $gen_is_active ? esc_attr($percent) : '0'; ?>%" aria-valuenow="<?php echo $gen_is_active ? esc_attr($percent) : '0'; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                  </div>
                  <div  class="twer-geojson-generator-box-wrap-col--2"><div id="js-twer-twer-progressbar-text-geojson" class="twer-progressbar-value-number"><?php echo $gen_is_active ? esc_attr($percent) : '0'; ?>%</div></div>
              </div>

          </div>

          <div class="twer-geojson-generator-box-wrap-log">
              <p style="margin-bottom: 0; color: #374151; font-size: 14px;"><?php esc_html_e('Last Generated:', 'treweler'); ?> <span id="js-twer-last-report-geojson-gen"><?php echo esc_html($end_formatted); ?></span></p>
          </div>
      </div>
    <?php


  $performance = ob_get_clean();



  return [
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_performance',
      'label' => esc_html__( 'GeoJSON Source', 'treweler' ),
      'value' => [
        [
          'type'  => 'checkbox',
          'name'  => 'geojson',
          'help' => esc_html__('Use GeoJSON files as a data source to speed up loading large datasets. Regenerate GeoJSON files after any changes to markers, templates, custom fields, or categories to keep data up to date.','treweler'),
          'class' => 'col',
          'value' => [
            [
              'label'   => '',
              'checked' => in_array( 'geojson',
                isset( $meta_data->map_performance['geojson'] ) ? (array) $meta_data->map_performance['geojson'] : [] ),
              'value'   => 'geojson'
            ]
          ]
        ],
      ]
    ],
    [
      'type'  => 'html',
      'label' => '',
      'name' => '',
      'id' => $checked_performance === 'yes' ? 'twer-geojson-block ' : 'twer-geojson-block d-none',
      'value' => $performance
    ],
    [
      'type'  => 'group',
      'name'  => $prefix . 'map_performance',
      'label' => esc_html__( 'Dynamic Loading', 'treweler' ),
      'value' => [
        [
          'type'  => 'checkbox',
          'name'  => 'dynamic',
          'class' => 'col',
          'help'  => esc_html__( 'Enables dynamic loading of HTML marker styles. Optimized marker styles are always loaded dynamically.', 'treweler' ),
          'value' => [
            [
              'label'   => '',
              'checked' => in_array( 'dynamic',
                isset( $meta_data->map_performance['dynamic'] ) ? (array) $meta_data->map_performance['dynamic'] : [] ),
              'value'   => 'dynamic'
            ]
          ]
        ],
      ]
    ],
  ];
}
