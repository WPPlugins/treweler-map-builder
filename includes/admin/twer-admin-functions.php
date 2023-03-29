<?php
/**
 * Treweler Admin Functions
 *
 * @package  Treweler/Admin/Functions
 * @version  0.24
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( ! function_exists( 'twer_get_screen_ids' ) ) {
  /**
   * Get all Treweler screen ids.
   *
   * @return array
   */
  function twer_get_screen_ids() {

    $twer_screen_id = sanitize_title( esc_html__( 'Treweler', 'treweler' ) );
    $screen_ids = [
      'route',
      'marker',
      'map',
      'twer-custom-fields',
      'twer-templates',
      'twer-shapes',
      'edit-map-category',
      'treweler_page_treweler-settings'
    ];

    return apply_filters( 'treweler_screen_ids', $screen_ids );
  }
}

if ( ! function_exists( 'twer_get_free_screen_ids' ) ) {
  /**
   * Get all Treweler free screen ids.
   *
   * @return array
   */
  function twer_get_free_screen_ids() {
    $screen_ids = [
      'map',
      'marker',
      'route',
      'treweler_page_treweler-shapes',
      'treweler_page_treweler-categories',
      'treweler_page_treweler-custom-fields',
      'treweler_page_treweler-templates',
    ];

    return apply_filters( 'treweler_free_screen_ids', $screen_ids );
  }
}


if ( ! function_exists( 'twer_do_settings_sections' ) ) {
  /**
   * Output Treweler settings in table
   *
   * @param $page
   *
   * @return void
   */
  function twer_do_settings_sections( $page ) {
    global $wp_settings_sections, $wp_settings_fields;

    if ( ! isset( $wp_settings_sections[ $page ] ) ) {
      return;
    }

    foreach ( (array) $wp_settings_sections[ $page ] as $section ) {
      if ( $section['title'] ) {
        echo "<h2>{$section['title']}</h2>\n";
      }

      if ( $section['callback'] ) {
        call_user_func( $section['callback'], $section );
      }

      if ( ! isset( $wp_settings_fields ) || ! isset( $wp_settings_fields[ $page ] ) || ! isset( $wp_settings_fields[ $page ][ $section['id'] ] ) ) {
        continue;
      }
      echo '<table class="form-table table twer-table twer-table--cells-2" role="presentation">';
      do_settings_fields( $page, $section['id'] );
      echo '</table>';
    }
  }
}


function twerSetFieldsProperties( array $fields ) {
  $fields = twerSetNamesForFields( $fields );
  $fields = twerSetClassAndIdForFields( $fields );
  $fields = twerSetHTMLAttributesForFields( $fields );
  $fields = twerAddMoreDomElementsForFields( $fields );
  $fields = twerSetValueFields( $fields );

  return $fields;
}


function twerPrepareFieldsBeforeOutput( array $fields, array $tabs ) {
  $fields = twerSetFieldsProperties( $fields );

  if ( ! empty( $tabs ) ) {
    $fields = twerSetFieldsForTabs( $fields, $tabs );
  }


  return $fields;
}

function twerSetFieldsForTabs( array $fields, array $tabs ) {
  $allFields = [];
  foreach ( $tabs as $tabName => $tabLabel ) {
    foreach ( $fields as $field ) {
      if ( isset( $field['tab'] ) ) {
        if ( $field['tab'] === $tabName ) {
          $allFields[ $tabName ][] = $field;
        }
      }
    }
  }

  return $allFields;
}

function twerIsGroupField( array $field ) {
  return isset( $field['group'] );
}

function twerApplyTabForFields( array $fields, $tabKey ) {
  foreach ( $fields as &$singleField ) {
    if ( ! empty( $tabKey ) ) {
      $singleField['tab'] = $tabKey;
    }
  }
  unset( $singleField );

  return $fields;
}


function twerAppendClassForField( array $field, $defaultClass, $DOMElementType ) {
  if ( isset( $field[ $DOMElementType ] ) ) {
    $field[ $DOMElementType ] = is_string( $field[ $DOMElementType ] ) ? $field[ $DOMElementType ] : $defaultClass . ' ' . implode( ' ', $field[ $DOMElementType ] );
  }

  return $field;
}

function twerSetValueFields( array $fields ) {
  global $post;

  foreach ( $fields as &$singleField ) {
    $savedValueForField = get_post_meta( $post->ID, $singleField['name'], true );

    if ( twerIsGroupField( $singleField ) ) {
      foreach ( $singleField['group'] as &$groupField ) {
        if('TREWELER_DEFAULT_VALUE' !== $savedValueForField) {
          $groupField['value'] = $savedValueForField[ $groupField['primaryName'] ];
        }
      }
      unset( $groupField );
    } else {
      if('TREWELER_DEFAULT_VALUE' !== $savedValueForField) {
        $singleField['value'] = $savedValueForField;
      }
    }
  }
  unset( $singleField );


  return $fields;
}

//add_filter( 'default_post_metadata', function($value, $object_id, $meta_key, $single, $meta_type) {
//  if (str_contains($meta_key, '_treweler_')) {
//    $value = 'TREWELER_DEFAULT_VALUE';
//  }
//  return $value;
//}, 10, 5 );

function twerGetGoToProMessage() {
  return apply_filters( 'twerSetGoToProMessage', esc_html__('This feature is only available with a Treweler Pro license. Upgrade to Pro version to get access to all plugin features and premium support.', 'treweler' ) );
}

function twerAddMoreDomElementsForFields( array $fields ) {
  $defaultDomElementsForField = [
    'append'       => '',
    'label_inline' => '',
    'note'         => '',
    'help'         => ''
  ];

  foreach ( $fields as &$singleField ) {
    if ( twerIsGroupField( $singleField ) ) {
      $singleField['group'] = twerSetHTMLAttributesForFields( $singleField['group'] );
    } else {
      $singleField = wp_parse_args( $singleField, $defaultDomElementsForField );
    }

  }
  unset( $singleField );

  return $fields;
}


function twerSetHTMLAttributesForFields( array $fields ) {
  $defaultHTMLAttributesForField = [];

  foreach ( $fields as &$singleField ) {
    if ( twerIsGroupField( $singleField ) ) {
      $singleField['group'] = twerSetHTMLAttributesForFields( $singleField['group'] );
    } else {
      switch ( $singleField['type'] ) {
        case 'selectNew' :
        case 'select' :
          $defaultHTMLAttributesForField = [
            'selected'   => '',
            'isMultiple' => false
          ];
          break;
        case 'file' :
        case 'image' :
          $defaultHTMLAttributesForField = [
            'label_image_add'    => esc_html__( 'Select File', 'treweler' ),
            'label_image_remove' => esc_html__( 'Remove', 'treweler' ),
            'label_image_change' => esc_html__( 'Change File', 'treweler' ),
            'image'              => '',
            'value'              => '',
          ];

          break;
        case 'number' :
          $defaultHTMLAttributesForField = [
            'placeholder' => 0,
            'value'       => '',
            'atts'        => []
          ];

          break;
        case 'colorpicker' :
          $colorpicker_custom_colors = get_option( 'treweler_mapbox_colorpicker_custom_color' );
          $colorpicker_default_colors = '#F44336|#EC407A|#E046C6|#B94AEF|#8559FF|#317DFC|#426D7E|#027F71|#008A43|#238C28|#4B7715|#756B11|#C06018|#9B5A45|#505050|#00B0F6|#00C5AF|#00BC5B|#18AF1F|#5DA900|#A19100|#FF7814|#FF5D28|#FFFFFF|#000000|';
          $colorpicker_extend_colors = $colorpicker_default_colors . $colorpicker_custom_colors;
          $defaultHTMLAttributesForField = [
            'label_colorpicker' => esc_html__( 'Select Color', 'treweler' ),
            'colors'            => $colorpicker_default_colors,
            'extends_colors'    => $colorpicker_extend_colors,
            'custom_colors'     => $colorpicker_custom_colors,
            'value'             => '',
          ];
          break;
      }
      $singleField = wp_parse_args( $singleField, $defaultHTMLAttributesForField );
    }

  }
  unset( $singleField );

  return $fields;
}

function twerSetClassAndIdForFields( array $fields ) {
  $defaultHTMLAttributesForRow = [
    'row_id'    => '',
    'row_class' => 'twer-row',
    'row_atts'  => '',
  ];

  $defaultHTMLAttributesForField = [
    'id'          => '',
    'class'       => 'form-control form-control-sm',
    'group_class' => 'form-group col col-220',
  ];
  foreach ( $fields as &$singleField ) {

    $defaultHTMLAttributesForRow['row_id'] = $singleField['primaryName'];

    if ( twerIsGroupField( $singleField ) ) {
      $singleField = wp_parse_args( $singleField, $defaultHTMLAttributesForRow );

      $singleField['group'] = twerSetClassAndIdForFields( $singleField['group'] );
    } else {

      $defaultHTMLAttributesForField['id'] = isset( $singleField['primaryGroupName'] ) ? $singleField['primaryGroupName'] . '_' . $singleField['primaryName'] : $singleField['primaryName'];
      $singleField = twerAppendClassForField( $singleField, 'form-group col', 'group_class' );

      $singleField = wp_parse_args( $singleField, array_merge( $defaultHTMLAttributesForRow, $defaultHTMLAttributesForField ) );
    }

  }
  unset( $singleField );

  return $fields;
}

function twerSetNamesForFields( array $fields ) {

  foreach ( $fields as &$singleField ) {
    if ( isset( $singleField['name'] ) ) {
      $singleField['primaryName'] = $singleField['name'];
      $singleField['name'] = '_treweler_' . $singleField['name'];

      if ( isset( $singleField['group'] ) ) {
        foreach ( $singleField['group'] as &$groupSingleField ) {
          if ( isset( $groupSingleField['name'] ) ) {
            $groupSingleField['primaryName'] = $groupSingleField['name'];
            $groupSingleField['primaryGroupName'] = $singleField['name'];
            $groupSingleField['name'] = $singleField['name'] . '[' . $groupSingleField['name'] . ']';
          }
        }
        unset( $groupSingleField );
      }
    }
  }

  unset( $singleField );

  return $fields;
}

function twerOutputTemplateElements( array $elements, array $settings = [] ) {
  wp_nonce_field( 'treweler_save_data', 'treweler_meta_nonce' );

  if ( TWER_OUTPUT_OLD_VIEWS_FOR_METABOXES ) {
    $oldViewFilename = isset( $elements['oldViewFilename'] ) ? $elements['oldViewFilename'] : '';

    if ( ! empty( $oldViewFilename ) ) {
      include TWER()->admin_views_path() . $oldViewFilename . '.php';
    }
  } else {
    $tabs = isset( $elements['tabs'] ) ? $elements['tabs'] : [];
    $fields = isset( $elements['fields'] ) ? $elements['fields'] : [];

    $fields = twerPrepareFieldsBeforeOutput( $fields, $tabs );


    $smarty = new TWER_Smarty();

    //var_dump($fields);

    $smarty->assign( 'tabs', $tabs );
    $smarty->assign( 'fields', $fields );
    $smarty->assign( 'settings', wp_parse_args( $settings, [
      'root_id'        => 'twer-root',
      'table_class'    => 'table',
      'table_th_class' => 'col-260 d-flex align-items-center twer-cell twer-cell--th',
      'table_td_class' => 'col twer-cell twer-cell--td',
    ] ) );
    $smarty->display( 'metabox.tpl' );
  }

}

