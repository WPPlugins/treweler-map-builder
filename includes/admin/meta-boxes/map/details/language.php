<?php

function getLanguageSettings() {
  global $post;
  $post_id = isset( $post->ID ) ? $post->ID : 0;

  $prefix = '_treweler_';
  $meta_data = twer_get_data( $post_id );


  $languages = [
    'ar'      => 'Arabic',
    'ca'      => 'Catalan',
    'cs'      => 'Czech',
    'da'      => 'Danish',
    'de'      => 'German',
    'el'      => 'Greek',
    'en'      => 'English',
    'es'      => 'Spanish',
    'fa'      => 'Farsi',
    'fi'      => 'Finnish',
    'fr'      => 'French',
    'he'      => 'Hebrew',
    'hu'      => 'Hungarian',
    'id'      => 'Indonesian',
    'it'      => 'Italian',
    'ja'      => 'Japanese',
    'ka'      => 'Georgian',
    'ko'      => 'Korean',
    'lv'      => 'Latvian',
    'ms'      => 'Malay',
    'nb'      => 'Norwegian Bokmål',
    'nl'      => 'Dutch',
    'no'      => 'Norwegian',
    'pl'      => 'Polish',
    'pt'      => 'Portuguese',
    'ro'      => 'Romanian',
    'ru'      => 'Russian',
    'sk'      => 'Slovak',
    'sl'      => 'Slovenian',
    'sr'      => 'Serbian',
    'sv'      => 'Swedish',
    'th'      => 'Thai',
    'tl'      => 'Tagalog',
    'tr'      => 'Turkish',
    'uk'      => 'Ukrainian',
    'vi'      => 'Vietnamese',
    'zh-Hans' => 'Simplified Chinese',
    'zh-Hant' => 'Traditional Chinese',
  ];


  $value = [
    [
      'value'    => 'browser',
      'label'    => esc_html__( 'Browser Language', 'treweler' ),
      'selected' => in_array( 'browser',
        isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [ 'browser' ] )
    ],
  ];

  foreach ( $languages as $lang_code => $lang_title ) {
    $value[] = [
      'value'    => $lang_code,
      'label'    => $lang_title,
      'selected' => in_array( $lang_code,
        isset( $meta_data->map_languanges ) ? (array) $meta_data->map_languanges : [ ] )
    ];
  }


  return [
    [
      'type'  => 'select',
      'name'  => $prefix . 'map_languanges',
      'label' => esc_html__( 'Languanges', 'treweler' ),
      'id'    => 'twer-map-languanges',
      'value' => $value
    ],
  ];
}
