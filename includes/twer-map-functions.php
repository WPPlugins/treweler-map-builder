<?php
/**
 * Treweler Map
 * Functions for the map system.
 *
 * @package  Treweler\Functions
 * @version  1.13
 */

defined( 'ABSPATH' ) || exit;

use \Symfony\Component\DomCrawler\Crawler;

function twerGetFiltersShowType( $mapId = null ): string {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}
	$storeLocatorFilters = get_post_meta( $mapId, '_treweler_store_locator_filters', true );
	switch ( $storeLocatorFilters ) {
		case 'yes' :
			$storeLocatorFilters = 'standard';
			break;
		case 'no' :
			$storeLocatorFilters = 'none';
			break;
	}

	return $storeLocatorFilters;
}

if ( ! function_exists( 'twerGetCategories' ) ) {
	/**
	 * Get All Treweler Categories For Map
	 * Can accept custom arguments to extract terms
	 *
	 * @param int|null $mapId
	 * @param array $args
	 *
	 * @return array
	 */
	function twerGetCategories( int $mapId, array $args = [] ): array {
		if ( TWER_IS_FREE ) {
			return [];
		}


		$categories_ids    = twer_get_sql_query_for_categories_for_map( $mapId, [ 'fields' => 'ids' ] );
		$uncategorizedId   = (int) get_option( 'default_map_category' );
		$showUncategorized = twerGetNormalMetaCheckboxValue( get_post_meta( $mapId, '_treweler_show_uncategorized', true ) );
		if ( $showUncategorized === 'no' ) {
			if ( ! empty( $categories_ids ) ) {
				foreach ( $categories_ids as $key => $term_id ) {
					if ( $term_id === $uncategorizedId ) {
						unset( $categories_ids[ $key ] );
					}
				}
			}
		}


		return apply_filters( 'twerSetOutputCategories', $categories_ids, $mapId, $args );
	}
}

function twer_get_map_categories( int $map_id ) {
	return apply_filters( 'twerSetOutputCategories', twer_get_sql_query_for_categories_for_map( $map_id ), $map_id );
}

function twer_get_sql_query_for_categories_for_map( int $mapId, $args = [] ) {
	$markers = get_posts( [
		'post_type'      => [ 'marker', 'route' ],
		'post_status'    => 'publish',
		'fields'         => 'ids',
		'posts_per_page' => - 1,
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => TWER_META_PREFIX . 'marker_map_id',
				'value'   => $mapId,
				'compare' => '='
			],
			[
				'key'     => TWER_META_PREFIX . 'marker_map_id',
				'value'   => serialize( strval( $mapId ) ),
				'compare' => 'LIKE'
			],
			[
				'key'     => TWER_META_PREFIX . 'route_map_id',
				'value'   => $mapId,
				'compare' => '='
			],
			[
				'key'     => TWER_META_PREFIX . 'route_map_id',
				'value'   => serialize( strval( $mapId ) ),
				'compare' => 'LIKE'
			]
		]
	] );

	return get_terms( wp_parse_args( $args, [
		'taxonomy'   => 'map-category',
		'object_ids' => $markers,
	] ) );

}

function twerMapCategorySelect( int $mapId, array $params = [], bool $echo = true ) {
	$selection_method = twer_get_meta( 'category_selection_method', $mapId, 'inverted' );

	$params = wp_parse_args( $params, [
		'area'                    => '',
		'include_force'           => false,
		'taxonomy'                => 'map-category',
		'multiple'                => true,
		'orderby'                 => 'name',
		'hierarchical'            => true,
		'hide_empty'              => true,
		'select_all'              => $selection_method === 'inverted',
		'depth'                   => 6,
		'name'                    => 'mapCatFieldName',
		'class'                   => 'map-category-field',
		'id'                      => 'mapCatField',
		'container_class'         => 'map-category-container twer-select-container js-twer-select-container',
		'container'               => true,
		'reset_button'            => true,
		'map_categories'          => true,
		'atts'                    => [],
		'show_empty_option'       => false,
		'show_empty_option_force' => false
	] );

	$categoriesIds = [];

	if ( $params['map_categories'] ) {
		$categoriesIds = twerGetCategories( $mapId );
		if ( empty( $categoriesIds ) ) {
			return [];
		}
	}


	$categories_html_list = '';
	if ( $params['container'] ) {
		$categories_html_list .= '<div class="' . $params['container_class'] . '">';
	}
	if ( $params['reset_button'] ) {
		$categories_html_list .= '<button type="button" class="btn twer-reset-select-btn js-twer-reset-select-btn d-none"><svg width="9" height="9"><use xlink:href="#reset-icon"></use></svg></button>';
	}
	ob_start();
	wp_dropdown_categories( $params );
	$html = ob_get_clean();

	if ( ! empty( $params['atts'] ) ) {
		$atts = '';
		foreach ( $params['atts'] as $attr_name => $attr_value ) {
			$atts .= ' ' . $attr_name . '="' . esc_attr( $attr_value ) . '" ';
		}
		$html = str_replace( '<select', '<select ' . $atts, $html );
	}


	$crawler = new Crawler( $html );

	if ( $params['show_empty_option'] ) {
		$selectNode = $crawler->filter( 'select' )->getNode( 0 );

		$option = $selectNode->ownerDocument->createElement( 'option', '' );
		$option->setAttribute( 'class', 'level-0' );
		$option->setAttribute( 'value', '' );
		$option->setAttribute( 'selected', 'selected' );


		$selectNode->insertBefore( $option, $selectNode->firstChild );

	}

	if ( $params['map_categories'] ) {
		$crawler->filter( 'option' )->each( function( Crawler $node, $i ) use ( $categoriesIds, $mapId ) {
			$term_id = (int) $node->attr( 'value' );

			$existingClass = $node->attr( 'class' ) ? $node->attr( 'class' ) . ' ' : '';
			$node->getNode( 0 )->setAttribute( 'class', $existingClass . 'category-item-' . $term_id );

			if ( ! in_array( $term_id, $categoriesIds, true ) ) {
				$node->getNode( 0 )->parentNode->removeChild( $node->getNode( 0 ) );
			}
		} );
	}


	if ( $params['include_force'] && ! empty( $params['include'] ) ) {
		$include_ids    = array_map( 'intval', explode( ',', $params['include'] ) );
		$existingValues = [];
		$crawler->filter( 'option' )->each( function( Crawler $node ) use ( &$existingValues ) {
			$existingValues[] = (int) $node->attr( 'value' );
		} );

		$selectNode = $crawler->filter( 'select' )->getNode( 0 );


		foreach ( $include_ids as $id ) {
			if ( in_array( $id, $existingValues, true ) || $id === 0 ) {
				continue;
			}
			$term     = get_term( $id, 'map-category' );
			$termName = ( ! is_wp_error( $term ) && $term ) ? $term->name : '';


			$option = $selectNode->ownerDocument->createElement( 'option', htmlspecialchars( $termName ) );
			$option->setAttribute( 'class', 'level-0' );
			$option->setAttribute( 'value', $id );

			$selectNode->appendChild( $option );

		}

	}


	if ( $params['show_empty_option_force'] ) {
		$selectNode = $crawler->filter( 'select' )->getNode( 0 );


		while ( $selectNode->hasChildNodes() ) {
			$selectNode->removeChild( $selectNode->firstChild );
		}


		$option = $selectNode->ownerDocument->createElement( 'option', '' );
		$option->setAttribute( 'class', 'level-0' );
		$option->setAttribute( 'value', '' );
		//$option->setAttribute( 'selected', 'selected' );

		$selectNode->appendChild( $option );

	}

	$updatedHtml = apply_filters( 'twer_get_html_categories_ddl', $crawler->filter( 'select' )->outerHtml(), $categoriesIds, $selection_method, $params );


	$categories_html_list .= $updatedHtml;

	if ( $params['container'] ) {
		$categories_html_list .= '</div>';
	}


	if ( $echo ) {
		echo $categories_html_list;
	} else {
		return $categories_html_list;
	}

}


/**
 * Get Current Store Locator type for Map (extended or simple)
 *
 * @param $mapId
 *
 * @return mixed
 */
function twerGetStoreLocatorType( $mapId = null ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}

	return get_post_meta( $mapId, '_treweler_store_locator_type', true );
}

if ( ! function_exists( 'twerGetRoutesForMap' ) ) {
	/**
	 * Get all routes for specific map
	 *
	 * @param int $mapId
	 * @param array $args
	 *
	 * @return array
	 */
	function twerGetRoutesForMap( int $mapId, array $args = [] ): array {
		$args   = wp_parse_args( $args, [
			'post_type'      => 'route',
			'post_status'    => 'publish',
			'posts_per_page' => - 1,
			'meta_query'     => [
				'relation' => 'OR',
				[
					'key'     => TWER_META_PREFIX . 'route_map_id',
					'value'   => $mapId,
					'compare' => '='
				],
				[
					'key'     => TWER_META_PREFIX . 'route_map_id',
					'value'   => serialize( strval( $mapId ) ),
					'compare' => 'LIKE'
				]
			]
		] );
		$routes = get_posts( $args );

		return apply_filters( 'twerOutputRoutesForMap', $routes, $args, $mapId );
	}
}

function twerGetMarkersForMap( $mapId = null, $customQueryParams = [] ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}


	$markers = get_posts( wp_parse_args( $customQueryParams, [
		'post_type'      => 'marker',
		'post_status'    => 'publish',
		'posts_per_page' => - 1,
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => '_treweler_marker_map_id',
				'value'   => $mapId,
				'compare' => '='
			],
			[
				'key'     => '_treweler_marker_map_id',
				'value'   => serialize( strval( $mapId ) ),
				'compare' => 'LIKE'
			]
		]
	] ) );


	if ( ! isset( $customQueryParams['fields'] ) ) {
		foreach ( $markers as &$marker ) {
			$marker->metaData = get_post_meta( $marker->ID );
		}
		unset( $marker );
	}

	return $markers;
}


function twerGetStoreLocatorRadiusParams( $mapId = null ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}

	return get_post_meta( $mapId, '_treweler_store_locator_radius', true );
}

function twerGetStoreLocatorRadiusDistance( $mapId = null, $shortForm = true ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}

	$radiusParams   = twerGetStoreLocatorRadiusParams( $mapId );
	$radiusDistance = $radiusParams['distance'] ?? 'kilometers';

	switch ( $radiusDistance ) {
		case 'kilometers' :
			$radiusDistance = $shortForm ? esc_html__( 'km', 'treweler' ) : esc_html__( 'kilometers', 'treweler' );
			break;
		case 'miles' :
			$radiusDistance = $shortForm ? esc_html__( 'mi', 'treweler' ) : esc_html__( 'miles', 'treweler' );
			break;
	}

	return $radiusDistance;
}

function twerGetStoreLocatorRadiusSize( $mapId = null ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}
	$radiusParams = twerGetStoreLocatorRadiusParams( $mapId );
	$radiusSizes  = $radiusParams['size'] ?? [ 'unlim', 1, 5, 10, 25, 50, 100, 500 ];
	if ( ! empty( $radiusSizes ) && is_array( $radiusSizes ) ) {
		foreach ( $radiusSizes as &$size ) {
			$size = is_numeric( $size ) ? (int) $size : $size;
		}
		unset( $size );
	}

	return $radiusSizes;
}

function twerGetDefaultRadiusSize( $mapId = null ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}

	$defaultRadiusSize = get_post_meta( $mapId, '_treweler_store_locator_radius_default', true );

	if ( is_numeric( $defaultRadiusSize ) && ! empty( $defaultRadiusSize ) ) {
		$defaultRadiusSize = (int) $defaultRadiusSize;
	} elseif ( empty( $defaultRadiusSize ) ) {
		$defaultRadiusSize = 10;
	}

	return apply_filters( 'twerSetDefaultRadiusSize', $defaultRadiusSize, $mapId );
}


function twerGetStoreLocatorRadiusForSelect( $mapId = null, $showWithDistance = true ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}

	$radiusDistance = twerGetStoreLocatorRadiusDistance( $mapId );
	$radiusSizes    = twerGetStoreLocatorRadiusSize( $mapId );

	if ( ! empty( $radiusSizes ) && is_array( $radiusSizes ) ) {
		foreach ( $radiusSizes as &$size ) {

			$label = $size === 'unlim' ? esc_html__( 'Unlimited', 'treweler' ) : $size;

			if ( $showWithDistance && $size !== 'unlim' ) {
				$label = sprintf( '%d %s', $size, $radiusDistance );
			}
			$size = [
				'value' => $size,
				'label' => $label
			];

		}
		unset( $size );
	}

	return $radiusSizes;
}


function twerGetRouteInfo( $map_id, $cat_id ) {
	$prefix      = '_treweler_';
	$args_routes = [
		'post_type'      => 'route',
		'post_status'    => 'publish',
		'posts_per_page' => '-1',
		'tax_query'      => [
			[
				'taxonomy'         => 'map-category',
				'field'            => 'term_id',
				'terms'            => $cat_id,
				'include_children' => false
			]
		],
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => $prefix . 'route_map_id',
				'value'   => $map_id,
				'compare' => '='
			],
			[
				'key'     => $prefix . 'route_map_id',
				'value'   => serialize( strval( $map_id ) ),
				'compare' => 'LIKE'
			]
		]
	];


	$get_routes    = new WP_Query( $args_routes );
	$col_routes_id = [];


	if ( $get_routes->post_count > 0 ) {
		foreach ( $get_routes->posts as $p => $s ) {
			$col_routes_id[] = $s->ID;
		}
	} else {
		$col_routes_id[] = 0;
	}

	$classes = [];
	if ( $col_routes_id >= 1 ) {

		foreach ( $col_routes_id as $c ) {
			$classes[] = 'route-' . $c;
		}
	} else {
		$classes = [ 'twer-no-route-toggle' ];
	}


	return implode( ' ', $classes );

}


function twer_get_routes_of_map( $mapId = '' ) {

	$prefix = '_treweler_';
	$args   = apply_filters( 'twerGetRoutesOfMapArgs', [
		'post_type'      => 'route',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => $prefix . 'route_map_id',
				'value'   => $mapId,
				'compare' => '='
			],
			[
				'key'     => $prefix . 'route_map_id',
				'value'   => serialize( strval( $mapId ) ),
				'compare' => 'LIKE'
			]
		]
	], $mapId );

	$getRoutes = new WP_Query( $args );
	if ( $getRoutes->post_count > 0 ) {
		$c = 0;
		foreach ( $getRoutes->posts as $k => $v ) {
          $route_meta = get_post_meta( $v->ID, '_treweler_route', true );

			$routes[ $c ]['id']               = $v->ID;
			$routes[ $c ]['routeCoords']      = get_post_meta( $v->ID, $prefix . 'route_line_coords', true );
			$routes[ $c ]['routeGPX']         = get_post_meta( $v->ID, $prefix . 'route_gpx_file', true );
			$routes[ $c ]['routeColor']       = get_post_meta( $v->ID, $prefix . 'route_line_color', true );
			$routes[ $c ]['routeProfile']     = get_post_meta( $v->ID, $prefix . 'route_profile', true );
			$routes[ $c ]['routeLineWidth']   = get_post_meta( $v->ID, $prefix . 'route_line_width', true ) ?: 3;
			$routes[ $c ]['routeLineOpacity'] = get_post_meta( $v->ID, $prefix . 'route_line_opacity', true ) ?: 1;
			$routes[ $c ]['routeLineDash']    = get_post_meta( $v->ID, $prefix . 'route_line_dash', true ) ?: 1;
			$routes[ $c ]['routeLineGap']     = get_post_meta( $v->ID, $prefix . 'route_line_gap', true ) ?: 0;
			$routes[ $c ]['routeCategory']    = twer_get_categories( $v->ID ?? 0 );

          $routes[ $c ]['border-color']    = $route_meta['border_color'] ?? '#ffffff';
          $routes[ $c ]['border-width']    = isset( $route_meta['border_width'] ) && is_numeric( $route_meta['border_width'] ) && $route_meta['border_width'] !== '' ? (int) $route_meta['border_width'] : 0;

			$c ++;
		}

		return $routes;
	}

	return [];
}

function twer_map_marker_data( $map_id ) {
    $map_meta = get_post_meta($map_id, '_treweler_map', true);
	$meta   = get_post_meta( $map_id );
	$prefix = '_treweler_';

	$tour_metadata = [];
    $map  = get_post_meta( $map_id, '_treweler_map', true );
    $markers_list = isset($map['tour']['markers']) ? $map['tour']['markers'] : [];

      $data_map_raw  = twer_get_meta( 'tour_marker_repeater', $map_id );
      $data_main = isset( $data_map_raw['main'] ) ? $data_map_raw['main'] : [];
      $data_map              = twer_isset( $data_map_raw ) ? $data_main : false;

  if(!empty($markers_list) && $markers_list !== '{}') {
    $data_map = json_decode( $markers_list, true );
  }


	$marker_zoom_parent    = twer_get_meta( 'marker_zoom_level', $map_id );
	$marker_bearing_parent = twer_get_meta( 'camera_initial_bearing', $map_id );
	$marker_pitch_parent   = twer_get_meta( 'camera_initial_pitch', $map_id );


	$nonce = isset( $meta['_treweler_noncefield'][0] ) ? true : false;

	if ( ! $nonce ) {
		$map_zoom_max_parent = twer_get_meta( 'map_max_zoom', $map_id );
		$map_zoom_min_parent = twer_get_meta( 'map_min_zoom', $map_id );
	} else {
		$newMapSettingsDataZoom = isset( $meta['_treweler_map_zoom_range'][0] ) ? $meta['_treweler_map_zoom_range'][0] : '';
		$_treweler_map_zoom     = maybe_unserialize( $newMapSettingsDataZoom );
		$map_zoom_max_parent    = is_numeric( $_treweler_map_zoom['max_zoom'] ) ? $_treweler_map_zoom['max_zoom'] : 24;
		$map_zoom_min_parent    = is_numeric( $_treweler_map_zoom['min_zoom'] ) ? $_treweler_map_zoom['min_zoom'] : 0;
	}

	$map_fly_speed_parent = twer_get_meta( 'tour_fly_speed', $map_id ) ?? '1.2';
	$map_fly_curve_parent = twer_get_meta( 'tour_fly_curve', $map_id ) ?? '1.42';

	$tour_offset_parent = twer_get_meta( 'tour_offset', $map_id ) ?? [
		'top'    => 0,
		'bottom' => 0,
		'left'   => 0,
		'right'  => 0
	];

	if ( empty( $tour_offset_parent ) ) {
		$tour_offset_parent = [
			'top'    => 0,
			'bottom' => 0,
			'left'   => 0,
			'right'  => 0
		];
	}

	$idx = 0;

	if ( !empty($data_map) ) {
		foreach ( $data_map as $item ) {
			if ( ! isset( $item['tour_marker_id'] ) || $item['tour_marker_id'] <= 0 || 'publish' !== get_post_status( $item['tour_marker_id'] ) ) {
				continue;
			}

			$adv_s = (bool) $item['tour_advanced_settings'] ?? false;

			if ( $adv_s ) {
				if ( $item['tour_marker_zoom'] > $map_zoom_max_parent ) {
					$marker_zoom = $map_zoom_max_parent;
				} elseif ( $item['tour_marker_zoom'] < $map_zoom_min_parent ) {
					$marker_zoom = $map_zoom_min_parent;
				} else {
					$marker_zoom = $item['tour_marker_zoom'];
				}
			} else {
				if ( $marker_zoom_parent > $map_zoom_max_parent ) {
					$marker_zoom = $map_zoom_max_parent;
				} elseif ( $marker_zoom_parent < $map_zoom_min_parent ) {
					$marker_zoom = $map_zoom_min_parent;
				} else {
					$marker_zoom = $marker_zoom_parent;
				}
			}


			$tour_metadata[ $idx ]['id'] = (int) $item['tour_marker_id'];

			if ( TWER_OLD_POPUP_FIELDS ) {
				$tour_marker_data               = twer_get_data( $item['tour_marker_id'] );
				$tour_metadata[ $idx ]['title'] = ! empty( $tour_marker_data->popup_heading ) ? $tour_marker_data->popup_heading : get_the_title( $item['tour_marker_id'] );;
			} else {
				$tour_metadata[ $idx ]['title'] = get_the_title( $item['tour_marker_id'] );

			}


			$marker_id        = (int) $item['tour_marker_id'];
			$marker           = twer_marker_prepare( $marker_id );
			$marker_meta_data = twer_get_data( $marker_id );

			$template_data    = [];
			$current_template = isset( $marker_meta_data->templates ) ? $marker_meta_data->templates : 'none';

			if ( 'none' !== $current_template && ! empty( $current_template ) && 'publish' === get_post_status( $current_template ) ) {
				$template_data = twerTemplateMetaDiff( twer_get_data( $current_template ) );
			}


			if ( ! empty( (array) $template_data ) ) {

				$marker_hide_in_locator = isset( $marker_meta_data->marker_hide_in_locator ) ? $marker_meta_data->marker_hide_in_locator : false;
				if ( is_array( $marker_hide_in_locator ) ) {
					$marker_hide_in_locator = true;
				}
				if ( empty( $marker_hide_in_locator ) ) {
					$marker_hide_in_locator = false;
				}

				$marker_template_hide_in_locator = isset( $template_data->marker_hide_in_locator ) ? $template_data->marker_hide_in_locator : false;
				if ( is_array( $marker_template_hide_in_locator ) ) {
					$marker_template_hide_in_locator = true;
				}
				if ( empty( $marker_template_hide_in_locator ) ) {
					$marker_template_hide_in_locator = false;
				}


              $marker_meta_data_popup_gallery = $marker_meta_data->popup_image ?? '';
              $template_data_popup_gallery    = $template_data->popup_image ?? '';



				$marker_meta_data = twerTemplateMerge( $marker_meta_data, $template_data );


				$lock_marker_hide_in_locator = get_post_meta( $marker_id, '_treweler_marker_hide_in_locator_lock', true );


				$marker_meta_data->marker_hide_in_locator = $lock_marker_hide_in_locator === 'open' ? $marker_hide_in_locator : $marker_template_hide_in_locator;




              $lock_stat_popup_gallery = get_post_meta( $marker_id, '_treweler_popup_image_lock', true );

             $marker_meta_data->popup_image = $lock_stat_popup_gallery === 'open' ? $marker_meta_data_popup_gallery : $template_data_popup_gallery;
			}


			$marker_hide_in_locator = isset( $marker_meta_data->marker_hide_in_locator ) ? $marker_meta_data->marker_hide_in_locator : false;
			if ( is_array( $marker_hide_in_locator ) ) {
				$marker_hide_in_locator = true;
			}
			if ( empty( $marker_hide_in_locator ) ) {
				$marker_hide_in_locator = false;
			}


			$tour_metadata[ $idx ]['geo']['lat']    = twer_get_data( $item['tour_marker_id'] )->marker_latlng[0];
			$tour_metadata[ $idx ]['geo']['lang']   = twer_get_data( $item['tour_marker_id'] )->marker_latlng[1];
			$tour_metadata[ $idx ]['geo']['str']    = "[" . twer_get_data( $item['tour_marker_id'] )->marker_latlng[1] . "," . twer_get_data( $item['tour_marker_id'] )->marker_latlng[0] . "]";
			$tour_metadata[ $idx ]['zoom']          = $marker_zoom;
			$tour_metadata[ $idx ]['hideInLocator'] = $marker_hide_in_locator;
			$tour_metadata[ $idx ]['bearing']       = $adv_s ? $item['tour_marker_bearing'] : $marker_bearing_parent;
			$tour_metadata[ $idx ]['pitch']         = $adv_s ? $item['tour_marker_pitch'] : $marker_pitch_parent;
			$tour_metadata[ $idx ]['flySpeed']      = $adv_s ? ( $item['tour_fly_speed'] ?: '1.2' ) : ( $map_fly_speed_parent ?: '1.2' );
			$tour_metadata[ $idx ]['flyCurve']      = $adv_s ? ( $item['tour_fly_curve'] ?: '1.42' ) : ( $map_fly_curve_parent ?: '1.42' );


          $show_nav_images = isset($map_meta['tour']['show_nav_images']) ? twerGetNormalMetaCheckboxValue($map_meta['tour']['show_nav_images']) : 'no';

          if($show_nav_images === 'yes' && !empty($marker_meta_data->popup_image)) {
              $image = explode(',', $marker_meta_data->popup_image);
              if(isset($image[0])) {
                $tour_metadata[ $idx ]['image'] = wp_get_attachment_image_url( $image[0], 'thumbnail' );
              }

          }



			if ( $adv_s ) {

				if ( ! empty( $item['tour_offset'] ) ) {
					foreach ( $item['tour_offset'] as $key => $offset ) {
						if ( ! is_numeric( $offset ) && empty( $offset ) ) {
							$item['tour_offset'][ $key ] = '0';
						}
					}
				}
				$tour_metadata[ $idx ]['tourOffsets'] = $item['tour_offset'];
			} else {
				foreach ( $tour_offset_parent as $key => $offset ) {
					if ( ! is_numeric( $offset ) && empty( $offset ) ) {
						$tour_offset_parent[ $key ] = '0';
					}
				}
				$tour_metadata[ $idx ]['tourOffsets'] = $tour_offset_parent;
			}

			$tour_metadata[ $idx ]['showPopUp']         = in_array( 'tour_marker_popup',
				(array) $item['tour_marker_popup'] );
			$tour_metadata[ $idx ]['popupDefault']      = in_array( 'open_default',
				(array) twer_get_data( $item['tour_marker_id'] )->popup_open_group['open_default'] );
			$tour_metadata[ $idx ]['advanced_settings'] = (bool) $adv_s;
			$idx ++;

		}
	}

	return $tour_metadata;
}


function twer_get_map_data() {
	$post_id = get_the_ID();

	// Get map ID for single page
	$map_id = get_post_meta( $post_id, '_treweler_cpt_dd_box_fullscreen', true );

	// Get map ID for iframe element
	$iframe_params = [];
	if ( twer_is_map_iframe() ) {
		$map_id        = twer_get_iframe_map_id();
		$iframe_params = twer_get_iframe_params();
	}

	$scrollzoom    = isset( $iframe_params['scrollzoom'] ) ? $iframe_params['scrollzoom'] : '';
	$zoombygesture = isset( $iframe_params['zoombygesture'] ) ? $iframe_params['zoombygesture'] : 'no';
	$lat_init      = isset( $iframe_params['lat'] ) ? $iframe_params['lat'] : '';
	$lon_init      = isset( $iframe_params['lon'] ) ? $iframe_params['lon'] : '';
	$zoom_init     = isset( $iframe_params['zoom'] ) ? $iframe_params['zoom'] : '';


	$meta = get_post_meta( $map_id );


	$nonce                  = isset( $meta['_treweler_noncefield'][0] ) ? true : false;
	$newMapSettingsData     = isset( $meta['_treweler_map_initial_point'][0] ) ? $meta['_treweler_map_initial_point'][0] : '';
	$newMapSettingsDataZoom = isset( $meta['_treweler_map_zoom_range'][0] ) ? $meta['_treweler_map_zoom_range'][0] : '';

	$newMapSettingsDataInitZoom = isset( $meta['_treweler_map_zoom'][0] ) ? $meta['_treweler_map_zoom'][0] : '';

	$_treweler_map_initial_point = maybe_unserialize( $newMapSettingsData );
	$_treweler_map_zoom          = maybe_unserialize( $newMapSettingsDataZoom );
	$_treweler_map_zoom1         = maybe_unserialize( $newMapSettingsDataInitZoom );

	if ( ! $nonce ) {
		$latlng = maybe_unserialize( $meta['_treweler_map_latlng'][0] );
	} else {
		$latlng = [
			$_treweler_map_initial_point['lat'],
			$_treweler_map_initial_point['lon'],
		];
	}

	if ( is_array( $latlng ) && ! empty( $latlng ) ) {
		foreach ( $latlng as $k => $v ) {
			${"ll$k"} = $v;
		}
	} else {
		$ll0 = 40.730610;
		$ll1 = - 73.935242;
	}
	$style       = $meta['_treweler_map_styles'][0];
	$customStyle = $meta['_treweler_map_custom_style'][0];


	$mapLightPresetMeta = get_post_meta( $map_id, '_treweler_map_light_preset', true );

	$map_light_preset = false;
	if ( $style === twerGetDefaultMapStyle() && trim( $customStyle ) === '' ) {
		$map_light_preset = empty( $mapLightPresetMeta ) ? 'day' : $mapLightPresetMeta;
	}


	if ( ! $nonce ) {
		$maxZoom = trim( $meta['_treweler_map_max_zoom'][0] ) != "" ? $meta['_treweler_map_max_zoom'][0] : 24;
		$minZoom = trim( $meta['_treweler_map_min_zoom'][0] ) != "" ? $meta['_treweler_map_min_zoom'][0] : 0;
		$zoom    = trim( $meta['_treweler_map_zoom'][0] ) != "" ? $meta['_treweler_map_zoom'][0] : 0;

		if ( is_array( maybe_unserialize( $zoom ) ) ) {
			$zoom = 0;
		}
	} else {
		$maxZoom = is_numeric( $_treweler_map_zoom['max_zoom'] ) ? $_treweler_map_zoom['max_zoom'] : 24;
		$minZoom = is_numeric( $_treweler_map_zoom['min_zoom'] ) ? $_treweler_map_zoom['min_zoom'] : 0;
		if ( isset( $_treweler_map_zoom1['number'] ) ) {
			$zoom = is_numeric( $_treweler_map_zoom1['number'] ) ? $_treweler_map_zoom1['number'] : 0;
		} else {
			$zoom = $_treweler_map_zoom1 !== '' ? $_treweler_map_zoom1 : 0;
		}
	}


	$iniBearing = $meta['_treweler_camera_initial_bearing'][0] ?? false;
	$iniPitch   = $meta['_treweler_camera_initial_pitch'][0] ?? false;
	//$allowPitch   = (bool) $meta['_treweler_camera_pitch'][0] ?? false;
	$allowBearing = (bool) $meta['_treweler_camera_bearing'][0] ?? false;
	$minPitch     = $allowBearing ? ( $meta['_treweler_camera_min_pitch'][0] ?? 0 ) : 0;
	$maxPitch     = $allowBearing ? ( $meta['_treweler_camera_max_pitch'][0] ?? 85 ) : 85;
	$languanges   = $meta['_treweler_map_languanges'][0] ?? 'browser';


	$projectionMeta = isset( $meta['_treweler_map_projection'][0] ) ? $meta['_treweler_map_projection'][0] : '';
	$projection     = trim( $projectionMeta ) != "" ? $projectionMeta : 'mercator';


	$meta_data = twer_get_data( $map_id );


	$cluster_color = isset( $meta['_treweler_map_cluster_color'][0] ) ? $meta['_treweler_map_cluster_color'][0] : '#4b7715';

	$cluster_marker_color        = twer_get_data_value( $meta_data, '#4b7715', 'map_optimized_cluster_marker', 'color' );
	$cluster_marker_size         = (int) twer_get_data_value( $meta_data, 14, 'map_optimized_cluster_marker', 'size' );
	$cluster_marker_border_color = twer_get_data_value( $meta_data, 'rgba(75, 119, 21, 0.2)', 'map_cluster_border', 'color' );
	$cluster_marker_border_size  = (int) twer_get_data_value( $meta_data, 8, 'map_cluster_border', 'size' );
	$cluster_marker_font_size    = (int) twer_get_data_value( $meta_data, 10, 'map_cluster_font', 'size' );
	$cluster_marker_font_color   = twer_get_data_value( $meta_data, '#fff', 'map_cluster_font', 'color' );


	$cluster_max_zoom = isset( $meta['_treweler_map_cluster_max_zoom'][0] ) ? $meta['_treweler_map_cluster_max_zoom'][0] : '14';
	if ( ! is_numeric( $cluster_max_zoom ) && empty( $cluster_max_zoom ) ) {
		$cluster_max_zoom = '14';
	}

	$cluster_radius = isset( $meta['_treweler_map_cluster_radius'][0] ) ? $meta['_treweler_map_cluster_radius'][0] : 50;

	if ( ! is_numeric( $cluster_radius ) || $cluster_radius === '' ) {
		$cluster_radius = 50;
	}


	$api_key          = twer_get_api_key();
	$cluster_features = $init_data = $circle_features = [];

	$tour_offsets    = [];
	$tour_offset_top = isset( $meta_data->tour_offset['top'] ) ? $meta_data->tour_offset['top'] : '0';
	if ( ! is_numeric( $tour_offset_top ) && empty( $tour_offset_top ) ) {
		$tour_offset_top = '0';
	}
	$tour_offset_bottom = isset( $meta_data->tour_offset['bottom'] ) ? $meta_data->tour_offset['bottom'] : '0';
	if ( ! is_numeric( $tour_offset_bottom ) && empty( $tour_offset_bottom ) ) {
		$tour_offset_bottom = '0';
	}
	$tour_offset_left = isset( $meta_data->tour_offset['left'] ) ? $meta_data->tour_offset['left'] : '0';
	if ( ! is_numeric( $tour_offset_left ) && empty( $tour_offset_left ) ) {
		$tour_offset_left = '0';
	}
	$tour_offset_right = isset( $meta_data->tour_offset['right'] ) ? $meta_data->tour_offset['right'] : '0';
	if ( ! is_numeric( $tour_offset_right ) && empty( $tour_offset_right ) ) {
		$tour_offset_right = '0';
	}

	$tour_offsets = [ $tour_offset_top, $tour_offset_bottom, $tour_offset_left, $tour_offset_right ];


  $tour_offset_breakpoint = isset($meta_data->map['tour']['offset_breakpoint']) ? (float) $meta_data->map['tour']['offset_breakpoint'] : 0;

	$intMapId = (int) $map_id;

	$script = "window.TWER = {};";


	$generate_geojson = 'no';
	$dynamic_loading  = 'no';
	if ( isset( $meta_data->map_performance ) ) {
		$generate_geojson = isset( $meta_data->map_performance['geojson'] ) ? twerGetNormalMetaCheckboxValue( $meta_data->map_performance['geojson'] ) : 'no';
		$dynamic_loading  = isset( $meta_data->map_performance['dynamic'] ) ? twerGetNormalMetaCheckboxValue( $meta_data->map_performance['dynamic'] ) : 'no';
	}


	if ( $dynamic_loading === 'no' && $generate_geojson === 'no' ) {
		//$features_all_html_data = apply_filters( 'twer_markers_data_output', twer_get_html_markers_collection( $intMapId ) );

		$category = $_GET['category'] ?? '';

		$data = [
			'success' => true,
			'data'    => TWER_Marker::get( $map_id, [
				'category' => $category
			] )
		];


		$script .= 'window.TWER_DATA_LOADER.markers = ' . wp_json_encode( $data, JSON_NUMERIC_CHECK ) . ';';
	}


	// Declare route JS data
	$route_features = twer_get_routes_features( (int) $map_id );
	$script         .= 'window.TWER.routeData = ' . wp_json_encode( [
			'type'     => 'FeatureCollection',
			'features' => $route_features
		], JSON_NUMERIC_CHECK ) . ';';


	$distance_scale          = false;
	$distance_scale_position = 'bottom-right';
	$distance_scale_unit     = 'imperial';
	if ( isset( $meta_data->map_controls['distance_scale'] ) ) {
		$distance_scale = in_array( 'distance_scale', (array) $meta_data->map_controls['distance_scale'] ) ? true : false;
	}
	if ( isset( $meta_data->map_controls['distance_position'] ) ) {
		$distance_scale_position = $meta_data->map_controls['distance_position'];
	}
	if ( isset( $meta_data->map_controls['distance_unit'] ) ) {
		$distance_scale_unit = $meta_data->map_controls['distance_unit'];
	}


	$allLayers = [ 'boundaries', 'showPlaceLabels', 'showPointOfInterestLabels', 'natural_features', 'showTransitLabels', 'transit', 'building_labels', 'buildings', 'pedestrian_labels', 'pedestrian_roads', 'showRoadLabels', 'roads', 'contour_lines', 'hillshade', 'land_structure', 'water_depth' ];
	$layers    = isset( $meta_data->map_layers ) ? $meta_data->map_layers : [
		'boundaries'         => 'boundaries',
		'place_labels'       => 'place_labels',
		'points_of_interest' => 'points_of_interest',
		'natural_features'   => 'natural_features',
		'transit_labels'     => 'transit_labels',
		'transit'            => 'transit',
		'building_labels'    => 'building_labels',
		'buildings'          => 'buildings',
		'pedestrian_labels'  => 'pedestrian_labels',
		'pedestrian_roads'   => 'pedestrian_roads',
		'road_labels'        => 'road_labels',
		'roads'              => 'roads',
		'contour_lines'      => 'contour_lines',
		'hillshade'          => 'hillshade',
		'land_structure'     => 'land_structure',
		'water_depth'        => 'water_depth'
	];


	$filteredLayers = array_keys( array_filter( $layers, static function( $value ) {
		return is_array( $value ) ? ! empty( $value ) : ! empty( trim( $value ) );
	} ) );
	$mapLayers      = array_map( static function( $key ) {
		switch ( $key ) {
			case 'place_labels':
				return 'showPlaceLabels';
			case 'road_labels':
				return 'showRoadLabels';
			case 'points_of_interest':
				return 'showPointOfInterestLabels';
			case 'transit_labels':
				return 'showTransitLabels';
			default:
				return $key;
		}
	}, $filteredLayers );


	$fullscreen          = false;
	$fullscreen_position = 'top-right';
    $fullscreen_style = 'mapbox-style';
	if ( isset( $meta_data->map_controls['fullscreen'] ) ) {
		$fullscreen = in_array( 'fullscreen', (array) $meta_data->map_controls['fullscreen'] ) ? true : false;
	}
	if ( isset( $meta_data->map_controls['fullscreen_position'] ) ) {
		$fullscreen_position = $meta_data->map_controls['fullscreen_position'];
	}
    if ( isset( $meta_data->map_controls['fullscreen_style'] ) ) {
        $fullscreen_style = $meta_data->map_controls['fullscreen_style'];
    }


	$search          = false;
	$search_position = 'top-left';
    $search_style = 'mapbox-style';
	if ( isset( $meta_data->map_controls['search'] ) ) {
		$search = in_array( 'search', (array) $meta_data->map_controls['search'] ) ? true : false;
	}
	if ( isset( $meta_data->map_controls['search_position'] ) ) {
		$search_position = $meta_data->map_controls['search_position'];
	}
    if ( isset( $meta_data->map_controls['search_style'] ) ) {
        $search_style= $meta_data->map_controls['search_style'];
    }


	$zoom_pan          = false;
	$zoom_pan_position = 'top-left';
	$zoom_pan_elements = 'zoom_compass';
    $zoom_pan_style = 'mapbox-style';

	if ( isset( $meta_data->map_controls['zoom_pan'] ) ) {
		$zoom_pan = in_array( 'zoom_pan', (array) $meta_data->map_controls['zoom_pan'] ) ? true : false;
	}

	if ( isset( $meta_data->map_controls['zoom_pan_position'] ) ) {
		$zoom_pan_position = $meta_data->map_controls['zoom_pan_position'];
	}

	if ( isset( $meta_data->map_controls['zoom_pan_elements'] ) ) {
		$zoom_pan_elements = $meta_data->map_controls['zoom_pan_elements'];
	}

    if ( isset( $meta_data->map_controls['zoom_pan_style'] ) ) {
        $zoom_pan_style = $meta_data->map_controls['zoom_pan_style'];
    }


	$geolocate          = false;
	$geolocate_position = 'top-right';
	$geolocate_style    = 'mapbox-style';
	if ( isset( $meta_data->map_controls['geolocate'] ) ) {
		$geolocate = in_array( 'geolocate', (array) $meta_data->map_controls['geolocate'] ) ? true : false;
	}
	if ( isset( $meta_data->map_controls['geolocate_position'] ) ) {
		$geolocate_position = $meta_data->map_controls['geolocate_position'];
	}

	if ( isset( $meta_data->map_controls['geolocate_style'] ) ) {
		$geolocate_style = $meta_data->map_controls['geolocate_style'];
	}


	if ( ! $nonce ) {
		$user_geolocation = isset( $meta_data->map_geoposition ) ? (bool) $meta_data->map_geoposition : false;
	} else {
		$user_geolocation_Checkbox = isset( $_treweler_map_initial_point['geoposition'] ) ? $_treweler_map_initial_point['geoposition'] : false;
		if ( is_array( $user_geolocation_Checkbox ) ) {
			$user_geolocation_Checkbox = reset( $user_geolocation_Checkbox );
		}
		$user_geolocation = empty( $user_geolocation_Checkbox ) ? false : true;
	}

	$centeredMapOnLoadUserGeolocation = isset( $meta_data->map_center_geolocation_on_load ) ? (bool) $meta_data->map_center_geolocation_on_load : true;

	$userLocationMarkerTemplateMetaValue = isset( $meta_data->map_user_location_marker_template ) ? $meta_data->map_user_location_marker_template : 'none';
	$userLocationMarkerTemplate          = 'none';

	switch ( $userLocationMarkerTemplateMetaValue ) {
		case 'none' :
			$userLocationMarkerTemplate = false;
			break;
		case 'default' :
			$userLocationMarkerTemplate = 'default';
			break;
		default:
			$userLocationMarkerTemplate = wp_json_encode( twer_get_marker_styles( (int) $userLocationMarkerTemplateMetaValue ), JSON_NUMERIC_CHECK );
	}

	$store_locator = isset( $meta_data->store_locator ) ? (bool) $meta_data->store_locator : false;

	$store_locator_close = isset( $meta_data->store_locator_close ) ? (bool) $meta_data->store_locator_close : false;

	$store_locator_type                         = isset( $meta_data->store_locator_type ) ? $meta_data->store_locator_type : 'extended';
	$store_locator_sidebar_open_button_position = isset( $meta_data->store_locator_sidebar_open_button_position ) ? $meta_data->store_locator_sidebar_open_button_position : 'middle';

	$store_locator_card_image_position = isset( $meta_data->store_locator_card_image_position ) ? $meta_data->store_locator_card_image_position : 'top';

	$store_locator_sidebar_position = isset( $meta_data->store_locator_sidebar_position ) ? $meta_data->store_locator_sidebar_position : 'left';


	$store_locator_card_fields_main_value   = '';
	$store_locator_marker_fields_main_value = '';

	$store_locator_marker_click_event = isset( $meta_data->store_locator_marker_click_event ) ? $meta_data->store_locator_marker_click_event : 'marker_details';
	$store_locator_card_click_event   = isset( $meta_data->store_locator_card_click_event ) ? $meta_data->store_locator_card_click_event : 'marker_details';
	$store_locator_zoom_on_click      = isset( $meta_data->store_locator_zoom_on_click ) ? $meta_data->store_locator_zoom_on_click : '';

	$store_locator_card_sorting = isset( $meta_data->store_locator_card_sorting ) ? $meta_data->store_locator_card_sorting : 'new_first';


	$map_location_marker = false;
	if ( isset( $meta_data->map_location_marker['show'] ) ) {
		$map_location_marker = in_array( 'show', (array) $meta_data->map_location_marker['show'] ) ? true : false;
	}


	$map_location_marker_template = isset( $meta_data->map_location_marker['template'] ) ? $meta_data->map_location_marker['template'] : 'none';
	$map_location_marker_template = 'none' !== $map_location_marker_template ? wp_json_encode( twer_get_marker_styles( (int) $map_location_marker_template ), JSON_NUMERIC_CHECK ) : false;


	$map_location_geolocation_marker = false;
	if ( isset( $meta_data->map_location_geolocation_marker['show'] ) ) {
		$map_location_geolocation_marker = in_array( 'show', (array) $meta_data->map_location_geolocation_marker['show'] ) ? true : false;
	}


	$map_location_geolocation_marker_template = isset( $meta_data->map_location_geolocation_marker['template'] ) ? $meta_data->map_location_geolocation_marker['template'] : 'none';
	$map_location_geolocation_marker_template = 'none' !== $map_location_geolocation_marker_template ? twer_get_marker_styles( (int) $map_location_geolocation_marker_template ) : (object) [];


	$map_location_focused_marker = false;
	if ( isset( $meta_data->map_location_focused_marker['show'] ) ) {
		$map_location_focused_marker = in_array( 'show', (array) $meta_data->map_location_focused_marker['show'] ) ? true : false;
	}


	$map_location_focused_marker_template = isset( $meta_data->map_location_focused_marker['template'] ) ? $meta_data->map_location_focused_marker['template'] : 'none';
	$map_location_focused_marker_template = 'none' !== $map_location_focused_marker_template ? twer_get_marker_styles( (int) $map_location_focused_marker_template ) : (object) [];


	$map_center_on_click = isset( $meta_data->map_center_on_click ) ? (bool) $meta_data->map_center_on_click : true;

	$map_auto_zoom_fitbounds = isset( $meta_data->map_auto_zoom_fitbounds ) ? (bool) $meta_data->map_auto_zoom_fitbounds : false;

	$map_antialiasing = isset( $meta_data->map_antialiasing ) ? (bool) $meta_data->map_antialiasing : false;


	if ( isset( $meta_data->store_locator_search['show'] ) ) {
		$store_locator_search = isset( $meta_data->store_locator_search['show'] ) ? (bool) $meta_data->store_locator_search['show'] : true;
	} else {
		$store_locator_search = isset( $meta_data->store_locator_search ) ? (bool) $meta_data->store_locator_search : true;
	}

	$store_locator_search_output_type = isset( $meta_data->store_locator_search['output_type'] ) ? $meta_data->store_locator_search['output_type'] : 'locations';


	$store_locator_geolocation = isset( $meta_data->store_locator_geolocation ) ? (bool) $meta_data->store_locator_geolocation : true;

	$store_locator_search_and_geolocation = twer_is_store_locator_search_and_geolocation_show();

	$store_locator_search_and_geolocation_output_type = isset( $meta_data->store_locator_search_and_geolocation['output_type'] ) ? $meta_data->store_locator_search_and_geolocation['output_type'] : 'locations';


	$store_locator_filters = isset( $meta_data->store_locator_filters ) ? $meta_data->store_locator_filters : true;

	if ( $store_locator_filters === 'yes' ) {
		$store_locator_filters = true;
	} else if ( $store_locator_filters === 'no' ) {
		$store_locator_filters = false;
	}

	$store_locator_filters_list = isset( $meta_data->filters_list ) ? $meta_data->filters_list : '';

	$store_locator_controls_position = isset( $meta_data->store_locator_positions ) ? $meta_data->store_locator_positions : 'top_right';

	$store_locator_radius = false;
	if ( isset( $meta_data->store_locator_radius['show'] ) ) {
		$store_locator_radius = in_array( 'show', (array) $meta_data->store_locator_radius['show'] ) ? true : false;
	}

	$store_locator_radius_size     = isset( $meta_data->store_locator_radius['size'] ) ? $meta_data->store_locator_radius['size'] : [];
	$store_locator_radius_distance = isset( $meta_data->store_locator_radius['distance'] ) ? $meta_data->store_locator_radius['distance'] : '';
	$store_locator_radius_default  = isset( $meta_data->store_locator_radius_default ) ? $meta_data->store_locator_radius_default : '';


	$store_locator_radius_area              = isset( $meta_data->store_locator_radius_area['show'] ) ? (bool) $meta_data->store_locator_radius_area['show'] : false;
	$store_locator_radius_area_fill_color   = isset( $meta_data->store_locator_radius_area_fill['color'] ) ? $meta_data->store_locator_radius_area_fill['color'] : 'rgba(67,142,228,0.3)';
	$store_locator_radius_area_stroke_color = isset( $meta_data->store_locator_radius_area_stroke['color'] ) ? $meta_data->store_locator_radius_area_stroke['color'] : '#438ee4';
	$store_locator_radius_area_stroke_width = isset( $meta_data->store_locator_radius_area_stroke['width'] ) ? $meta_data->store_locator_radius_area_stroke['width'] : '2';


	$store_locator_radius_size = ! empty( $store_locator_radius_size ) ? wp_json_encode( $store_locator_radius_size ) : wp_json_encode( [ $store_locator_radius_default ] );


	$bg_overlay = isset( $meta_data->bg_overlay ) ? $meta_data->bg_overlay : 'rgba(255,255,255,0)';
	if ( ! $nonce ) {
		$world_copy = isset( $meta_data->world_copy ) ? (bool) $meta_data->world_copy : true;
	} else {
		$world_copyCheckbox = isset( $meta_data->world_copy ) ? $meta_data->world_copy : true;


		if ( is_array( $world_copyCheckbox ) ) {
			$world_copyCheckbox = reset( $world_copyCheckbox );
		}
		$world_copy = empty( $world_copyCheckbox ) ? false : true;
	}

	$boundaries = isset( $meta_data->boundaries ) ? (bool) $meta_data->boundaries : false;


	$regions_cap = isset( $meta_data->boundaries_regions ) ? $meta_data->boundaries_regions : 'world';
	if ( is_array( $regions_cap ) ) {
		$boundaries_regions = isset( $meta_data->boundaries_regions['region'] ) ? $meta_data->boundaries_regions['region'] : 'world';
	} else {
		$boundaries_regions = $regions_cap;
	}

	$boundaries_regions_selected = isset( $meta_data->boundaries_regions_selected ) ? $meta_data->boundaries_regions_selected : '';
	$boundaries_fill_main        = isset( $meta_data->boundaries_fill['main'] ) ? $meta_data->boundaries_fill['main'] : 'rgba(161, 191, 227, 0.5)';
	$boundaries_fill_hover       = isset( $meta_data->boundaries_fill['hover'] ) ? $meta_data->boundaries_fill['hover'] : '#6B89AD';
	$boundaries_fill_selected    = isset( $meta_data->boundaries_fill['selected'] ) ? $meta_data->boundaries_fill['selected'] : '#3384E4';

	$boundaries_stroke_color = isset( $meta_data->boundaries_stroke['color'] ) ? $meta_data->boundaries_stroke['color'] : '#203146';
	$boundaries_stroke_width = isset( $meta_data->boundaries_stroke['width'] ) ? $meta_data->boundaries_stroke['width'] : '1';
	if ( ! is_numeric( $boundaries_stroke_width ) && empty( $boundaries_stroke_width ) ) {
		$boundaries_stroke_width = 1;
	}

	$boundaries_accuracy = isset( $meta_data->boundaries_regions['accuracy'] ) ? $meta_data->boundaries_regions['accuracy'] : 'medium';

	$boundaries_regions_hide          = isset( $meta_data->boundaries_regions_hide ) ? $meta_data->boundaries_regions_hide : '';
	$boundaries_regions_custom_colors = isset( $meta_data->boundaries_regions_custom_colors ) ? $meta_data->boundaries_regions_custom_colors : '';


	$disable_drag_pan               = isset( $meta_data->disable_drag_pan ) ? (bool) $meta_data->disable_drag_pan : false;
	$restrict_panning               = isset( $meta_data->restrict_panning ) ? (bool) $meta_data->restrict_panning : false;
	$restrict_panning_southwest_lat = isset( $meta_data->restrict_panning_southwest['lat'] ) ? $meta_data->restrict_panning_southwest['lat'] : 0;
	$restrict_panning_southwest_lon = isset( $meta_data->restrict_panning_southwest['lon'] ) ? $meta_data->restrict_panning_southwest['lon'] : 0;

	$restrict_panning_northeast_lat = isset( $meta_data->restrict_panning_northeast['lat'] ) ? $meta_data->restrict_panning_northeast['lat'] : 0;
	$restrict_panning_northeast_lon = isset( $meta_data->restrict_panning_northeast['lon'] ) ? $meta_data->restrict_panning_northeast['lon'] : 0;

	if ( empty( $restrict_panning_southwest_lat ) && ! is_numeric( $restrict_panning_southwest_lat ) ) {
		$restrict_panning_southwest_lat = 0;
	}
	if ( empty( $restrict_panning_southwest_lon ) && ! is_numeric( $restrict_panning_southwest_lon ) ) {
		$restrict_panning_southwest_lon = 0;
	}

	if ( empty( $restrict_panning_northeast_lat ) && ! is_numeric( $restrict_panning_northeast_lat ) ) {
		$restrict_panning_northeast_lat = 0;
	}
	if ( empty( $restrict_panning_northeast_lon ) && ! is_numeric( $restrict_panning_northeast_lon ) ) {
		$restrict_panning_northeast_lon = 0;
	}


	$restrict_panning_data = [
		[ $restrict_panning_southwest_lon, $restrict_panning_southwest_lat ],
		[ $restrict_panning_northeast_lon, $restrict_panning_northeast_lat ],
	];


	$action_on_click  = isset( $meta_data->boundaries_onclick ) ? $meta_data->boundaries_onclick : 'none';
	$boundaries_links = isset( $meta_data->boundaries_links ) ? $meta_data->boundaries_links : '';


	$boundaries_onhover        = isset( $meta_data->boundaries_onhover['type'] ) ? $meta_data->boundaries_onhover['type'] : 'none';
	$boundaries_onhover_prefix = isset( $meta_data->boundaries_onhover['prefix'] ) ? $meta_data->boundaries_onhover['prefix'] : '';
	$boundaries_values_regions = isset( $meta_data->boundaries_values_regions ) ? $meta_data->boundaries_values_regions : '';

	/**
	 * $ll0 = 40.730610;
	 * $ll1 = - 73.935242;
	 */
	if ( twer_is_map_iframe() ) {
		if ( ! empty( $lat_init ) && is_numeric( $lat_init ) ) {
			$ll0 = $lat_init;
		}
		if ( ! empty( $lon_init ) && is_numeric( $lon_init ) ) {
			$ll1 = $lon_init;
		}
		if ( ! empty( $zoom_init ) && is_numeric( $zoom_init ) ) {
			$zoom = $zoom_init;
		}
	} else {
		$is_page_map_custom = get_post_meta( $post_id, '_treweler_page_map_custom', true );

		if ( ! empty( $is_page_map_custom ) ) {
			$page_map_initial_point = get_post_meta( $post_id, '_treweler_page_map_initial_point', true );
			$page_map_zoom          = get_post_meta( $post_id, '_treweler_page_map_zoom', true );


			$page_map_initial_point_lat = isset( $page_map_initial_point['lat'] ) ? $page_map_initial_point['lat'] : '';
			$page_map_initial_point_lon = isset( $page_map_initial_point['lon'] ) ? $page_map_initial_point['lon'] : '';
			$page_map_zoom_number       = isset( $page_map_zoom['number'] ) ? $page_map_zoom['number'] : '';


			if ( ! empty( $page_map_initial_point_lat ) && is_numeric( $page_map_initial_point_lat ) ) {
				$ll0 = $page_map_initial_point_lat;
			}
			if ( ! empty( $page_map_initial_point_lon ) && is_numeric( $page_map_initial_point_lon ) ) {
				$ll1 = $page_map_initial_point_lon;
			}
			if ( ! empty( $page_map_zoom_number ) && is_numeric( $page_map_zoom_number ) ) {
				$zoom = $page_map_zoom_number;
			}
		}

	}

	$tourShowMarkerNames = twer_get_meta( 'tour_show_marker_names', $map_id );
	if ( is_array( $tourShowMarkerNames ) ) {
		$tourShowMarkerNames = reset( $tourShowMarkerNames );
	}
	$tour_show_name = empty( $tourShowMarkerNames ) ? false : true;


	$tourIndexNumberStyle = get_post_meta( $map_id, '_treweler_tour_numbered_markers_style', true );

	$tourIndexNumberOffset   = get_post_meta( $map_id, '_treweler_tour_numbered_markers_offset', true );
	$tourIndexNumberSettings = [
		'fontColor'  => $tourIndexNumberStyle['color'] ?? '#000000',
		'fontSize'   => ! empty( $tourIndexNumberStyle['font_size'] ) && is_numeric( $tourIndexNumberStyle['font_size'] ) ? (int) $tourIndexNumberStyle['font_size'] : 12,
		'fontWeight' => ! empty( $tourIndexNumberStyle['font_weight'] ) && is_numeric( $tourIndexNumberStyle['font_weight'] ) ? (int) $tourIndexNumberStyle['font_weight'] : 400,
		'offset'     => [
			'top'    => ! empty( $tourIndexNumberOffset['top'] ) && is_numeric( $tourIndexNumberOffset['top'] ) ? (int) $tourIndexNumberOffset['top'] : 0,
			'bottom' => ! empty( $tourIndexNumberOffset['bottom'] ) && is_numeric( $tourIndexNumberOffset['bottom'] ) ? (int) $tourIndexNumberOffset['bottom'] : 0,
			'left'   => ! empty( $tourIndexNumberOffset['left'] ) && is_numeric( $tourIndexNumberOffset['left'] ) ? (int) $tourIndexNumberOffset['left'] : 0,
			'right'  => ! empty( $tourIndexNumberOffset['right'] ) && is_numeric( $tourIndexNumberOffset['right'] ) ? (int) $tourIndexNumberOffset['right'] : 0
		]
	];


	$showUncategorized = twerGetNormalMetaCheckboxValue( get_post_meta( $map_id, '_treweler_show_uncategorized', true ) );
	$uncategorizedId   = (int) get_option( 'default_map_category' );


	$directions = [
		'enable' => false
	];
	if ( twerIsEnableDirections( $map_id ) ) {
		$directions = [
			'enable'                => isset( $meta_data->enable_directions ) && (bool) $meta_data->enable_directions,
			'profile'               => $meta_data->directions_routing_profile ?? 'traffic',
			'resetIconPosition'     => $meta_data->directions_reset_position ?? 'top-left',
			'startDirectionsMarker' => $meta_data->directions_start_marker ?? 'user-geolocation',
		];
	}

	$map_id = (int) $map_id;


	$permalinks               = false;
	$default_query_categories = apply_filters( 'twer_default_permalink_query_categories', 'all', $map_id );

	$categories       = twer_get_map_categories( $map_id );
	$category_mapping = [];

	if ( ! empty( $categories ) ) {
		foreach ( $categories as $category_single ) {
			if ( isset( $category_single->slug ) ) {
				$category_mapping[ $category_single->term_id ] = $category_single->name;
			}
		}
	}

	if ( ! twer_is_map_iframe() ) {

		$map_permalink_coordinates_zoom = false;
		if ( isset( $meta_data->map_permalink['coordinates_zoom'] ) ) {
			$map_permalink_coordinates_zoom = in_array( 'coordinates_zoom', (array) $meta_data->map_permalink['coordinates_zoom'] ) ? true : false;
		}

		$map_permalink_marker_id = false;
		if ( isset( $meta_data->map_permalink['marker_id'] ) ) {
			$map_permalink_marker_id = in_array( 'marker_id', (array) $meta_data->map_permalink['marker_id'] ) ? true : false;
		}

		$map_permalink_categories = false;
		if ( isset( $meta_data->map_permalink['categories'] ) ) {
			$map_permalink_categories = in_array( 'categories', (array) $meta_data->map_permalink['categories'] ) ? true : false;
		}

		$query_args    = [];
		$query_filters = [];

		if ( $map_permalink_categories ) {
			$query_filters[] = 'cats';


			if ( empty( $categories ) ) {
				$query_args['cats'] = $default_query_categories;
			} else {
				$query_args['cats'] = $_GET['cats'] ?? $default_query_categories;
				$term_slugs         = [];
				foreach ( $categories as $category ) {
					if ( isset( $category->slug ) ) {
						$term_slugs[ $category->slug ] = $category->term_id;
					}
				}
				if ( ! is_array( $permalinks ) ) {
					$permalinks = [];
				}
				$permalinks['category_mapping'] = $term_slugs;
			}
		}


		if ( $map_permalink_coordinates_zoom ) {
			$query_filters[] = 'coordinates_zoom';

			$ll0  = $query_args['lat'] = $_GET['lat'] ?? round( $ll0, 8 );
			$ll1  = $query_args['lng'] = $_GET['lng'] ?? round( $ll1, 8 );
			$zoom = $query_args['zoom'] = $_GET['zoom'] ?? $zoom;
		}

		if ( $map_permalink_marker_id && isset( $_GET['marker'] ) ) {
			$query_filters[]      = 'marker';
			$query_args['marker'] = $_GET['marker'];
		}


		if ( ! empty( $query_filters ) ) {
			$permalinks = wp_parse_args( $permalinks, [
				'query_default_categories' => $default_query_categories,
				'query_filters'            => $query_filters,
				'query_args'               => $query_args,
				'query'                    => add_query_arg( $query_args, '', '/' )
			] );
		}
	}

	$selection_method = twer_get_meta( 'category_selection_method', $map_id, 'inverted' );

	$upload_dir     = wp_upload_dir();
	$upload_baseurl = $upload_dir['baseurl'];


	$store_locator_view_post_search = [
		'enable' => false
	];
	$store_locator_visible_search   = false;
	if ( isset( $meta_data->store_locator_visible_search['show'] ) ) {
		$store_locator_visible_search = in_array( 'show', (array) $meta_data->store_locator_visible_search['show'] ) ? true : false;
	}


	$store_locator_visible_search_enable_by_default = false;
	if ( isset( $meta_data->store_locator_visible_search['enable_by_default'] ) ) {
		$store_locator_visible_search_enable_by_default = in_array( 'enable_by_default', (array) $meta_data->store_locator_visible_search['enable_by_default'] ) ? true : false;
	}


	$store_locator_search_and_geolocation_params = [
		'enable' => false
	];

	if ( twerStoreLocatorIsExtended( $map_id ) ) {
		if ( $store_locator_visible_search ) {
			$store_locator_view_post_search = [
				'enable'   => true,
				'label'    => esc_html__( 'Search visible area', 'treweler' ),
				'checked'  => $store_locator_visible_search_enable_by_default,
				'position' => $meta_data->store_locator_visible_search['position'] ?? 'top-center'
			];

		}


		if ( $store_locator_search_and_geolocation ) {
			$store_locator_search_and_geolocation_params = [
				'enable'     => true,
				'outputType' => $store_locator_search_and_geolocation_output_type
			];
		}
	}


	$store_locator_search_area = [
		'enable' => false
	];

	if ( $store_locator_radius_area ) {
		$store_locator_search_area = [
			'enable'       => $store_locator_radius_area,
			'fill_color'   => $store_locator_radius_area_fill_color,
			'stroke_color' => $store_locator_radius_area_stroke_color,
			'stroke_width' => $store_locator_radius_area_stroke_width === '' || ! is_numeric( $store_locator_radius_area_stroke_width ) ? 2 : (int) $store_locator_radius_area_stroke_width
		];
	}


	$map_style = trim( $customStyle ) != '' ? $customStyle : $style;

	if ( $map_style === 'mapbox://styles/mapbox/standard-beta' ) {
		$map_style = 'mapbox://styles/mapbox/standard';
	}

	// Fill init map data
	$script .= 'window.TWER.initData = ' . wp_json_encode( apply_filters( 'twerResultMapSettings', [
			'uploadsBaseUrl'               => $upload_baseurl,
			'mapPageId'                    => (int) $map_id,
			'accessToken'                  => esc_js( $api_key ),
			'container'                    => 'twer-map',
			'style'                        => $map_style,
			'customStyle'                  => trim( $customStyle ),
			'mapLightPreset'               => $map_light_preset,
			'uncat_id'                     => (int) get_option( 'default_map_category', 0 ),
			'categories'                   => [
				'selection_method' => $selection_method
			],
			'center'                       => [ esc_js( $ll1 ), esc_js( $ll0 ) ],
			'zoom'                         => esc_js( $zoom ),
			'minZoom'                      => esc_js( $minZoom ),
			'projection'                   => esc_js( $projection ),
			'maxZoom'                      => esc_js( $maxZoom ),
			'allowTour'                    => twer_isset( twer_get_meta( 'enable_tour', $map_id ) ),
			'tourData'                     => twer_map_marker_data( $map_id ) ? wp_json_encode( twer_map_marker_data( $map_id ), JSON_NUMERIC_CHECK ) : '{}',
			'tourPopUp'                    => twer_isset( twer_get_meta( 'tour_show_marker_popups', $map_id ) ),
			'tourNumberSettings'           => $tourIndexNumberSettings,
			'tourLabelMarker'              => $tour_show_name,
			'tourAutoRun'                  => twer_isset( twer_get_meta( 'tour_auto_run', $map_id ) ),
			'tourType'                     => esc_js( $meta_data->tour_type ?? 'jump' ),
			'tourFlySpeed'                 => esc_js( $meta_data->tour_fly_speed ?? '1.2' ),
			'tourOffsets'                  => $tour_offsets,
            'tourOffsetBreakpoint' => $tour_offset_breakpoint,
			'tourFlyCurve'                 => esc_js( $meta_data->tour_fly_curve ?? '1.42' ),
			'allowBearing'                 => esc_js( $allowBearing ),
			'iniBearing'                   => esc_js( $iniBearing ),
			//'allowPitch'               => esc_js( $allowPitch ),
			'iniPitch'                     => esc_js( $iniPitch ),
			'maxPitch'                     => esc_js( $maxPitch ),
			'minPitch'                     => esc_js( $minPitch ),
			'mapLanguange'                 => esc_js( $languanges ),
			'showUncategorized'            => $showUncategorized,
			'uncategorizedId'              => $uncategorizedId,
			'allowCluster'                 => (bool) twer_isset( twer_get_meta( 'map_enable_clustering', $map_id ) ),
			'cluster'                      => [
				'clusterColor' => $cluster_marker_color,
				'radius'       => $cluster_marker_size,
				'borderColor'  => $cluster_marker_border_color,
				'borderSize'   => $cluster_marker_border_size,
				'fontSize'     => $cluster_marker_font_size,
				'fontColor'    => $cluster_marker_font_color
			],
			'storeLocatorViewPortSearch'   => $store_locator_view_post_search,
			'allowStoreLocator'            => $store_locator,
			'storeLocatorControlsPosition' => $store_locator_controls_position,
			'storeLocatorMarker'           => $map_location_marker,
			'storeLocatorMarkerTemplate'   => $map_location_marker_template,


			'storeLocatorGeolocationMarker'         => $map_location_geolocation_marker,
			'storeLocatorGeolocationMarkerTemplate' => $map_location_geolocation_marker_template,

			'storeLocatorFocusedMarker'         => $map_location_focused_marker,
			'storeLocatorFocusedMarkerTemplate' => $map_location_focused_marker_template,

			'storeLocatorFilters'                   => $store_locator_filters,
			'storeLocatorFiltersList'               => $store_locator_filters_list,
			'mapCenterOnClick'                      => $map_center_on_click,
			'mapAutoZoomFitbounds'                  => $map_auto_zoom_fitbounds,
			'mapAntialiasing'                       => $map_antialiasing,
			'storeLocatorSearch'                    => [
				'enable'     => $store_locator_search,
				'outputType' => $store_locator_search_output_type
			],
			'storeLocatorGeolocation'               => $store_locator_geolocation,
			'storeLocatorType'                      => $store_locator_type,
			'storeLocatorSidebarOpenButtonPosition' => $store_locator_sidebar_open_button_position,
			'storeLocatorCardImagePosition'         => $store_locator_card_image_position,
			'storeLocatorSidebarClose'              => $store_locator_close,
			'storeLocatorSidebarPosition'           => $store_locator_sidebar_position,
			'storeLocatorCardFieldsMainValue'       => $store_locator_card_fields_main_value,
			'storeLocatorMarkerFieldsMainValue'     => $store_locator_marker_fields_main_value,
			'storeLocatorSearchAndGeolocation'      => $store_locator_search_and_geolocation_params,

			'storeLocatorSearchArea' => $store_locator_search_area,

			'storeLocatorRadius'            => $store_locator_radius,
			'storeLocatorRadiusSize'        => $store_locator_radius_size,
			'storeLocatorRadiusDistance'    => $store_locator_radius_distance,
			'storeLocatorRadiusDefault'     => $store_locator_radius_default,
			'storeLocatorMarkerClickEvent'  => $store_locator_marker_click_event,
			'storeLocatorCardClickEvent'    => $store_locator_card_click_event,
			'storeLocatorCardSorting'       => $store_locator_card_sorting,
			'storeLocatorZoomOnClick'       => $store_locator_zoom_on_click,
			'storeLocatorStrings'           => wp_json_encode( [
				'placeholder' => esc_html__( 'Search Radius', 'treweler' ),
				'unlim'       => esc_html__( 'Unlimited', 'treweler' ),
				'km'          => esc_html__( 'km', 'treweler' ),
				'mi'          => esc_html__( 'mi', 'treweler' )
			] ),
			'storeLocatorSearchPlaceholder' => esc_html__( 'Search by location or address', 'treweler' ),
			'storeLocatorSearchNoResults'   => esc_html__( 'No results found', 'treweler' ),

			'actionOnHoverBoundaries' => $boundaries_onhover,
			'boundariesValuesPrefix'  => $boundaries_onhover_prefix,
			'boundariesValues'        => $boundaries_values_regions,

			'disableDragPan'      => $disable_drag_pan,
			'restrictPanning'     => $restrict_panning,
			'restrictPanningData' => $restrict_panning_data,


			'actionOnClickBoundaries' => $action_on_click,
			'boundariesLinks'         => $boundaries_links,

			'boundaries'         => $boundaries,
			'boundariesRegions'  => $boundaries_regions,
			'boundariesAccuracy' => $boundaries_accuracy,

			'boundariesRegionsHide'         => $boundaries_regions_hide,
			'boundariesRegionsCustomColors' => $boundaries_regions_custom_colors,

			'boundariesRegionsSelected' => $boundaries_regions_selected,
			'boundariesFillMain'        => $boundaries_fill_main,
			'boundariesFillHover'       => $boundaries_fill_hover,
			'boundariesFillSelected'    => $boundaries_fill_selected,
			'boundariesStrokeColor'     => $boundaries_stroke_color,
			'boundariesStrokeWidth'     => $boundaries_stroke_width,


			'categoryMapping' => $category_mapping,
			'categoryFilter'  => isset( $meta_data->category_filter ) ? (bool) $meta_data->category_filter : false,
			'permalinks'      => $permalinks,

			'worldCopy'                 => $world_copy,
			'bgOverlay'                 => esc_js( $bg_overlay ),
			'clusterColor'              => esc_js( $cluster_color ),
			'clusterMaxZoom'            => esc_js( $cluster_max_zoom ),
			'clusterRadius'             => (float) $cluster_radius,
			'wordmarkPosition'          => ! empty( $meta_data->wordmark_position ) ? esc_js( $meta_data->wordmark_position ) : 'bottom-left',
			'attributionPosition'       => ! empty( $meta_data->attribution_position ) ? esc_js( $meta_data->attribution_position ) : 'bottom-right',
			'compactAttribution'        => twer_isset( $meta_data->compact_attribution ),
			'scaleControl'              => $distance_scale,
			'scaleControlPosition'      => esc_js( $distance_scale_position ),
			'scaleControlUnit'          => esc_js( $distance_scale_unit ),
			'layers'                    => $mapLayers,
			'fullscreenControl'         => $fullscreen,
			'fullscreenControlPosition' => esc_js( $fullscreen_position ),
			'searchControl'             => $search,
			'searchControlPlaceholder'  => esc_html__( 'Enter search...', 'treweler' ),
			'searchControlPosition'     => esc_js( $search_position ),
			'zoomControl'               => $zoom_pan,
			'zoomControlPosition'       => esc_js( $zoom_pan_position ),
			'zoomControlElements'       => esc_js( $zoom_pan_elements ),
			'geolocateControl'          => $geolocate,
			'geolocateControlPosition'  => esc_js( $geolocate_position ),
			'geolocateControlStyle'     => esc_js( $geolocate_style ),
            'fullscreenControlStyle'     => esc_js( $fullscreen_style ),
            'zoomPanControlStyle'     => esc_js( $zoom_pan_style ),
            'searchControlStyle'     => esc_js( $search_style ),
			'scrollZoom'                => ( $scrollzoom !== 'no' ) ? true : false,
			'zoomByGesture'             => ( $zoombygesture === 'no' ) ? false : $zoombygesture,

			'userGeolocation'                  => $user_geolocation,
			'userGeolocationCenteredMapOnLoad' => $centeredMapOnLoadUserGeolocation,
			'userGeolocationMarkerTemplate'    => $userLocationMarkerTemplate,
			'directions'                       => $directions
		], $map_id, $cluster_features, $route_features ), JSON_NUMERIC_CHECK ) . '';

	$script .= "";

	return $script;
}


function twer_the_tour_widget( $arrows_position, $start_message, $tour_number ) { ?>
    <div class="tour-row tr-<?php echo esc_attr( str_ireplace( '_', '-', $arrows_position ) ); ?>">

        <div class="twer-tour-image js-twer-tour-image"></div>

        <div class="text-label <?php echo empty( trim( $start_message ) ) ? 'only-numbers' : ''; ?> <?php echo esc_attr( $tour_number ? 'twer-tour-number-container-js ' : ' ' ); ?>">
            <div class="twer-label__inner">
				<?php if ( $tour_number ): ?>
                    <div class="twer-tour-number">01/08</div>
                    <div class="twer-tour-number-label"><?php echo esc_attr( $start_message ?? esc_html__( 'USE BUTTONS TO START A TOUR',
							'treweler' ) ); ?></div>
				<?php else: echo esc_attr( $start_message ); endif; ?>
            </div>
        </div>

        <div class="arrow-btn">
            <button type="button" class="btn-tour btn-tour-left" id="btn-tour-left"></button>
            <button type="button" class="btn-tour btn-tour-right" id="btn-tour-right"></button>
        </div>
    </div>
	<?php
}


function twer_marker_prepare( $marker_id ) {
	$prefix           = '_treweler_';
	$lagacyFilter     = 'twerGetMarkersOfMapArgs';
	$markers          = [];
	$template_data    = [];


  $primary_category                  = get_post_meta( $marker_id, '_treweler_marker_primary_category', true );
  $primary_category_color          = get_term_meta( $primary_category, '_treweler_map_category_color', true );

	$current_template = get_post_meta( $marker_id, $prefix . 'templates', true );

	if ( 'none' !== $current_template && ! empty( $current_template ) ) {
		$template_data = twerTemplateMetaDiff( twer_get_data( $current_template ) );
	}

	$marker_data = twer_get_data( $marker_id );

	if ( ! empty( (array) $template_data ) ) {


		$markers['id']         = $marker_id;
		$markers['style']      = isset( $marker_data->marker_style_lock ) && $marker_data->marker_style_lock === 'close' ? $template_data->marker_style : $marker_data->marker_style;
		$markers['halo_color'] = isset( $marker_data->marker_halo_color_lock ) && $marker_data->marker_halo_color_lock === 'close' ? $template_data->marker_halo_color : $marker_data->marker_halo_color;
		$halo_opacity          = isset( $marker_data->marker_halo_opacity_lock ) && $marker_data->marker_halo_opacity_lock === 'close' ? $template_data->marker_halo_opacity : $marker_data->marker_halo_opacity;

		if ( ! is_numeric( $halo_opacity ) && empty( $halo_opacity ) ) {
			$halo_opacity = 0.5;
		}
		$markers['halo_opacity'] = $halo_opacity;






		$template_data_circle_marker_size = $template_data->circle_marker_size ?? 5;
		$marker_data_circle_marker_size   = $marker_data->circle_marker_size ?? 5;

		$circle_marker_size = ! isset( $marker_data->circle_marker_size_lock ) || $marker_data->circle_marker_size_lock === 'close' ? $template_data_circle_marker_size : $marker_data_circle_marker_size;
		if ( ! is_numeric( $circle_marker_size ) && empty( $circle_marker_size ) ) {
			$circle_marker_size = 5;
		}
		$markers['circle-marker_size'] = $circle_marker_size;



      $template_data_circle_marker_border_use_category_color = $template_data->circle_marker_border_use_category_color ? twerGetNormalMetaCheckboxValue($template_data->circle_marker_border_use_category_color) : 'no';
      $marker_data_circle_marker_border_use_category_color   = isset($marker_data->circle_marker_border_use_category_color) ? twerGetNormalMetaCheckboxValue($marker_data->circle_marker_border_use_category_color) : 'no';
      $border_use_category_color = ! isset( $marker_data->circle_marker_border_use_category_color_lock ) || $marker_data->circle_marker_border_use_category_color_lock === 'close' ? $template_data_circle_marker_border_use_category_color : $marker_data_circle_marker_border_use_category_color;



		$template_data_circle_marker_border_color = $template_data->circle_marker_border_color ?? '#fff';
		$marker_data_circle_marker_border_color   = $marker_data->circle_marker_border_color ?? '#fff';

        $marker_border_color =  ! isset( $marker_data->circle_marker_border_color_lock ) || $marker_data->circle_marker_border_color_lock === 'close' ? $template_data_circle_marker_border_color : $marker_data_circle_marker_border_color;




      if($border_use_category_color === 'yes' && $primary_category_color !== 'rgba(255, 255, 251, 1)' && $primary_category_color !== 'rgb(255, 255, 251)' && !empty($primary_category_color) && $primary_category !== '-1') {
        $marker_border_color = $primary_category_color;
      }



		$markers['circle-border_color']           = $marker_border_color;


        $template_data_circle_marker_use_category_color = $template_data->circle_marker_use_category_color ? twerGetNormalMetaCheckboxValue($template_data->circle_marker_use_category_color) : 'no';
        $marker_data_circle_marker_use_category_color   = isset($marker_data->circle_marker_use_category_color) ? twerGetNormalMetaCheckboxValue($marker_data->circle_marker_use_category_color) : 'no';

        $use_category_color = ! isset( $marker_data->circle_marker_use_category_color_lock ) || $marker_data->circle_marker_use_category_color_lock === 'close' ? $template_data_circle_marker_use_category_color : $marker_data_circle_marker_use_category_color;



		$template_data_circle_marker_color = $template_data->circle_marker_color ?? '#f44336';
		$marker_data_circle_marker_color   = $marker_data->circle_marker_color ?? '#f44336';

        $marker_color =  ! isset( $marker_data->circle_marker_color_lock ) || $marker_data->circle_marker_color_lock === 'close' ? $template_data_circle_marker_color : $marker_data_circle_marker_color;
        if($use_category_color === 'yes' && $primary_category_color !== 'rgba(255, 255, 251, 1)' && $primary_category_color !== 'rgb(255, 255, 251)' && !empty($primary_category_color)  && $primary_category !== '-1') {
            $marker_color = $primary_category_color;
        }

		$markers['circle-dotcenter_color'] = $marker_color;

		$template_data_circle_marker_border_width = $template_data->circle_marker_border_width ?? 5;
		$marker_data_circle_marker_border_width   = $marker_data->circle_marker_border_width ?? 5;
		$circle_border_width                      = ! isset( $marker_data->circle_marker_border_width_lock ) || $marker_data->circle_marker_border_width_lock === 'close' ? $template_data_circle_marker_border_width : $marker_data_circle_marker_border_width;
		if ( ! is_numeric( $circle_border_width ) && empty( $circle_border_width ) ) {
			$circle_border_width = 5;
		}
		$markers['circle-border_width'] = $circle_border_width;


		$marker_inner_size = isset( $marker_data->marker_size_lock ) && $marker_data->marker_size_lock === 'close' ? $template_data->marker_size : $marker_data->marker_size;
		if ( ! is_numeric( $marker_inner_size ) && empty( $marker_inner_size ) ) {
			$marker_inner_size = 12;
		}
		$markers['inner_size'] = $marker_inner_size;

		$markers['border_color']    = isset( $marker_data->marker_border_color_lock ) && $marker_data->marker_border_color_lock === 'close' ? $template_data->marker_border_color : $marker_data->marker_border_color;


		$markers['dotcenter_color'] = isset( $marker_data->marker_dotcenter_color_lock ) && $marker_data->marker_dotcenter_color_lock === 'close' ? $template_data->marker_dotcenter_color : $marker_data->marker_dotcenter_color;
		$border_width               = isset( $marker_data->marker_border_width_lock ) && $marker_data->marker_border_width_lock === 'close' ? $template_data->marker_border_width : $marker_data->marker_border_width;
		if ( ! is_numeric( $border_width ) && empty( $border_width ) ) {
			$border_width = 0;
		}
		$markers['border_width'] = $border_width;

		$corner_radius = isset( $marker_data->marker_corner_radius_lock ) && $marker_data->marker_corner_radius_lock === 'close' ? $template_data->marker_corner_radius : $marker_data->marker_corner_radius;
		if ( ! is_numeric( $corner_radius ) && empty( $corner_radius ) ) {
			$corner_radius = 50;
		}
		$markers['corner_radius'] = $corner_radius;


		$corner_radius_units = isset( $marker_data->marker_corner_radius_units_lock ) && $marker_data->marker_corner_radius_units_lock === 'close' ? $template_data->marker_corner_radius_units : $marker_data->marker_corner_radius_units;
		if ( empty( $corner_radius_units ) ) {
			$corner_radius_units = '%';
		}
		$markers['corner_radius_units'] = $corner_radius_units;


		$dot_icon_show            = isset( $marker_data->picker_dot_lock ) && $marker_data->picker_dot_lock === 'close' ? $template_data->picker_dot : $marker_data->picker_dot;
		$markers['dot_icon_show'] = (bool) twer_isset( $dot_icon_show );
		$dot_icon_size            = isset( $marker_data->dot_icon_size_lock ) && $marker_data->dot_icon_size_lock === 'close' ? $template_data->dot_icon_size : $marker_data->dot_icon_size;
		if ( ! is_numeric( $dot_icon_size ) && empty( $dot_icon_size ) ) {
			$dot_icon_size = 15;
		}
		$markers['dot_icon_size']  = $dot_icon_size;
		$markers['dot_icon_color'] = isset( $marker_data->dot_icon_color_lock ) && $marker_data->dot_icon_color_lock === 'close' ? $template_data->dot_icon_color : $marker_data->dot_icon_color;
		$markers['dot_icon']       = isset( $marker_data->dot_icon_picker_lock ) && $marker_data->dot_icon_picker_lock === 'close' ? $template_data->dot_icon_picker : $marker_data->dot_icon_picker;


		$markers['color_balloon'] = isset( $marker_data->marker_color_balloon_lock ) && $marker_data->marker_color_balloon_lock === 'close' ? $template_data->marker_color_balloon : $marker_data->marker_color_balloon;
		$size_balloon             = isset( $marker_data->marker_size_balloon_lock ) && $marker_data->marker_size_balloon_lock === 'close' ? $template_data->marker_size_balloon : $marker_data->marker_size_balloon;
		if ( ! is_numeric( $size_balloon ) && empty( $size_balloon ) ) {
			$size_balloon = 18;
		}
		$markers['size_balloon']         = $size_balloon;
		$markers['border_color_balloon'] = isset( $marker_data->marker_border_color_balloon_lock ) && $marker_data->marker_border_color_balloon_lock === 'close' ? $template_data->marker_border_color_balloon : $marker_data->marker_border_color_balloon;
		$border_width_balloon            = isset( $marker_data->marker_border_width_balloon_lock ) && $marker_data->marker_border_width_balloon_lock === 'close' ? $template_data->marker_border_width_balloon : $marker_data->marker_border_width_balloon;
		if ( ! is_numeric( $border_width_balloon ) && empty( $border_width_balloon ) ) {
			$border_width_balloon = 4;
		}
		$markers['border_width_balloon'] = $border_width_balloon;
		$markers['dot_color']            = isset( $marker_data->marker_dot_color_lock ) && $marker_data->marker_dot_color_lock === 'close' ? $template_data->marker_dot_color : $marker_data->marker_dot_color;
		$marker_dot_size                 = isset( $marker_data->marker_dot_size_lock ) && $marker_data->marker_dot_size_lock === 'close' ? $template_data->marker_dot_size : $marker_data->marker_dot_size;
		if ( ! is_numeric( $marker_dot_size ) && empty( $marker_dot_size ) ) {
			$marker_dot_size = 8;
		}
		$markers['dot_size'] = $marker_dot_size;


		$markers['color_triangle'] = isset( $marker_data->marker_color_triangle_lock ) && $marker_data->marker_color_triangle_lock === 'close' ? $template_data->marker_color_triangle : $marker_data->marker_color_triangle;

		$width_triangle = isset( $marker_data->marker_width_triangle_lock ) && $marker_data->marker_width_triangle_lock === 'close' ? $template_data->marker_width_triangle : $marker_data->marker_width_triangle;
		if ( ! is_numeric( $width_triangle ) && empty( $width_triangle ) ) {
			$width_triangle = 12;
		}
		$markers['width_triangle'] = $width_triangle;

		$height_triangle = isset( $marker_data->marker_height_triangle_lock ) && $marker_data->marker_height_triangle_lock === 'close' ? $template_data->marker_height_triangle : $marker_data->marker_height_triangle;
		if ( ! is_numeric( $height_triangle ) && empty( $height_triangle ) ) {
			$height_triangle = 10;
		}
		$markers['height_triangle'] = $height_triangle;


        if ( !isset( $marker_data->picker_lock )) {
            $picker_show = $template_data->picker ?? false;
        } else {
            if ( isset( $marker_data->picker_lock ) && $marker_data->picker_lock === 'close' ) {
                $picker_show = $template_data->picker ?? false;
            } else {
                $picker_show = $marker_data->picker ?? false;
            }
        }


		$markers['balloon_icon_show'] = (bool) twer_isset( $picker_show );

        if (! isset( $marker_data->balloon_icon_size_lock )) {
            $balloon_icon_size = $template_data->balloon_icon_size ?? 15;
        } else {

            if ( isset( $marker_data->balloon_icon_size_lock ) && $marker_data->balloon_icon_size_lock === 'close' ) {
                $balloon_icon_size = $template_data->balloon_icon_size ?? 15;
            } else {
                $balloon_icon_size = $marker_data->balloon_icon_size ?? 15;
            }
        }

		if ( ! is_numeric( $balloon_icon_size ) && empty( $balloon_icon_size ) ) {
			$balloon_icon_size = 15;
		}
		$markers['balloon_icon_size'] = $balloon_icon_size;

        if ( !isset( $marker_data->balloon_icon_color_lock ) ) {
            $balloon_icon_color = $template_data->balloon_icon_color ?? '#ffffff';
        } else {
            if ( isset( $marker_data->balloon_icon_color_lock ) && $marker_data->balloon_icon_color_lock === 'close' ) {
                $balloon_icon_color = $template_data->balloon_icon_color ?? '#ffffff';
            } else {
                $balloon_icon_color = $marker_data->balloon_icon_color ?? '#ffffff';
            }
        }

		$markers['balloon_icon_color'] = $balloon_icon_color;

        if(!isset($marker_data->balloon_icon_picker_lock)) {
            $balloon_icon = $template_data->balloon_icon_picker ?? '';
        } else {
            if ( isset( $marker_data->balloon_icon_picker_lock ) && $marker_data->balloon_icon_picker_lock === 'close' ) {
                $balloon_icon = $template_data->balloon_icon_picker ?? '';
            } else {
                $balloon_icon = $marker_data->balloon_icon_picker ?? '';
            }
        }

		$markers['balloon_icon'] = $balloon_icon;


		if ( isset( $marker_data->marker_color_lock ) && $marker_data->marker_color_lock === 'close' ) {
			$marker_color_inner = $template_data->marker_color ?? '';
		} else {
			$marker_color_inner = $marker_data->marker_color ?? '';
		}
		$markers['color'] = $marker_color_inner;


		if ( isset( $marker_data->marker_latlng_lock ) && $marker_data->marker_latlng_lock === 'close' ) {
			$marker_lat_lng = $template_data->marker_latlng ?? '';
		} else {
			$marker_lat_lng = $marker_data->marker_latlng ?? '';
		}

		$markers['latlng'] = $marker_lat_lng;


		// STARTCUSTOM
		$marker_primary_category                   = get_post_meta( $marker_id, '_treweler_marker_primary_category', true );
		$marker_primary_category_image_id          = get_term_meta( $marker_primary_category, '_treweler_map_category_thumbnail_id', true );
		$marker_primary_category_image_id_featured = get_term_meta( $marker_primary_category, '_treweler_map_category_thumbnail_id_featured', true );


		if ( isset( $marker_data->marker_custom_featured_category_lock ) && $marker_data->marker_custom_featured_category_lock === 'close' ) {
			$marker_custom_featured_category = $template_data->marker_custom_featured_category ?? - 1;
		} else {
			if ( ! isset( $marker_data->marker_custom_featured_category_lock ) ) {
				$marker_custom_featured_category = $template_data->marker_custom_featured_category ?? - 1;
			} else {
				$marker_custom_featured_category = $marker_data->marker_custom_featured_category ?? - 1;
			}
		}
		$marker_custom_featured_category = (int) $marker_custom_featured_category;

		if ( isset( $marker_data->marker_performance_custom_featured_category_lock ) && $marker_data->marker_performance_custom_featured_category_lock === 'close' ) {
			$marker_performance_custom_featured_category = $template_data->marker_performance_custom_featured_category ?? - 1;
		} else {
			if ( ! isset( $marker_data->marker_performance_custom_featured_category_lock ) ) {
				$marker_performance_custom_featured_category = $template_data->marker_performance_custom_featured_category ?? - 1;
			} else {
				$marker_performance_custom_featured_category = $marker_data->marker_performance_custom_featured_category ?? - 1;
			}
		}
		$marker_performance_custom_featured_category = (int) $marker_performance_custom_featured_category;


		if ( isset( $marker_data->marker_use_category_image_lock ) && $marker_data->marker_use_category_image_lock === 'close' ) {
			$marker_use_category_image = $template_data->marker_use_category_image ?? false;
		} else {
			if ( ! isset( $marker_data->marker_use_category_image_lock ) ) {
				$marker_use_category_image = $template_data->marker_use_category_image ?? false;
			} else {
				$marker_use_category_image = $marker_data->marker_use_category_image ?? false;
			}
		}
		$marker_use_category_image = twerGetNormalMetaCheckboxValue( $marker_use_category_image );


		if ( 'yes' === $marker_use_category_image && ! empty( $marker_custom_featured_category ) && $marker_custom_featured_category !== - 1 && has_term( $marker_custom_featured_category, 'map-category', $marker_id ) ) {
			if ( ! empty( $marker_primary_category_image_id_featured ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id_featured );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );
			} elseif ( ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );
			} else {
				if ( isset( $marker_data->thumbnail_id_lock ) && $marker_data->thumbnail_id_lock === 'close' ) {
					$marker_primary_category_image = $template_data->thumbnail_id ?? '';
				} else {
					if ( ! isset( $marker_data->thumbnail_id_lock ) ) {
						$marker_primary_category_image = $template_data->thumbnail_id ?? '';
					} else {
						$marker_primary_category_image = $marker_data->thumbnail_id ?? '';
					}
				}

				if ( is_numeric( $marker_primary_category_image ) ) {
					$marker_primary_category_image = wp_get_attachment_image_src( $marker_primary_category_image, 'full' );
					$marker_primary_category_image = $marker_primary_category_image[0] ?? $marker_primary_category_image;
				}
			}

			$markers['icon'] = $marker_primary_category_image;
		} else {
			if ( 'yes' === $marker_use_category_image && ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$markers['icon'] = $marker_primary_category_image;
			} else {

				if ( isset( $marker_data->thumbnail_id_lock ) && $marker_data->thumbnail_id_lock === 'close' ) {
					$thumbnail_id = $template_data->thumbnail_id ?? '';
				} else {
					if ( ! isset( $marker_data->thumbnail_id_lock ) ) {
						$thumbnail_id = $template_data->thumbnail_id ?? '';
					} else {
						$thumbnail_id = $marker_data->thumbnail_id ?? '';
					}
				}

				if ( is_numeric( $thumbnail_id ) ) {
					$thumbnail_id = wp_get_attachment_image_src( $thumbnail_id, 'full' );
					$thumbnail_id = $thumbnail_id[0] ?? $thumbnail_id;
				}

				$markers['icon'] = $thumbnail_id;
			}
		}


		if ( isset( $marker_data->marker_cursor_lock ) && $marker_data->marker_cursor_lock === 'close' ) {
			$cursor = $template_data->marker_cursor ?? 'pointer';
		} else {
			if ( isset( $marker_data->marker_cursor_lock ) ) {
				$cursor = $marker_data->marker_cursor ?? 'pointer';
			} else {
				$cursor = $template_data->marker_cursor ?? 'pointer';
			}

		}


		$markers['cursor'] = $cursor;


		if ( isset( $marker_data->marker_position_lock ) && $marker_data->marker_position_lock === 'close' ) {
			$anchor = $template_data->marker_position ?? 'center';
		} else {
			if ( isset( $marker_data->marker_position_lock ) ) {
				$anchor = $marker_data->marker_position ?? 'center';
			} else {
				$anchor = $template_data->marker_position ?? 'center';
			}
		}


		$markers['anchor'] = $anchor;


		if ( isset( $marker_data->marker_icon_size_lock ) && $marker_data->marker_icon_size_lock === 'close' ) {
			$marker_icon_size = $template_data->marker_icon_size ?? 0;
		} else {
			if ( isset( $marker_data->marker_icon_size_lock ) ) {
				$marker_icon_size = $marker_data->marker_icon_size ?? 0;
			} else {
				$marker_icon_size = $template_data->marker_icon_size ?? 0;
			}
		}

		$markers['size'] = $marker_icon_size;


		if ( isset( $marker_data->marker_img_size_lock ) && $marker_data->marker_img_size_lock === 'close' ) {
			$markerSize = $template_data->marker_img_size ?? 42;
		} else {
			if ( isset( $marker_data->marker_img_size_lock ) ) {
				$markerSize = $marker_data->marker_img_size ?? 42;
			} else {
				$markerSize = $template_data->marker_img_size ?? 42;
			}
		}

		if ( $markerSize === '' ) {
			$markerSize = 42;
		}


		$markers['markerSize'] = $markerSize;


		if ( isset( $marker_data->custom_marker_use_category_image_lock ) && $marker_data->custom_marker_use_category_image_lock === 'close' ) {
			$custom_marker_use_category_image = $template_data->custom_marker_use_category_image ?? false;
		} else {
			if ( ! isset( $marker_data->custom_marker_use_category_image_lock ) ) {
				$custom_marker_use_category_image = $template_data->custom_marker_use_category_image ?? false;
			} else {
				$custom_marker_use_category_image = $marker_data->custom_marker_use_category_image ?? false;
			}
		}
		$custom_marker_use_category_image = twerGetNormalMetaCheckboxValue( $custom_marker_use_category_image );


		if ( 'yes' === $custom_marker_use_category_image && ! empty( $marker_performance_custom_featured_category ) && $marker_performance_custom_featured_category !== - 1 && has_term( $marker_performance_custom_featured_category, 'map-category', $marker_id ) ) {
			if ( ! empty( $marker_primary_category_image_id_featured ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id_featured );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );
				$icon_cat_url                  = $marker_primary_category_image;
				$icon_cat_id                   = $marker_primary_category_image_id_featured;
			} elseif ( ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$icon_cat_url = $marker_primary_category_image;
				$icon_cat_id  = $marker_primary_category_image_id;
			} else {
				if ( isset( $marker_data->custom_marker_image_file_lock ) && $marker_data->custom_marker_image_file_lock === 'close' ) {
					$custom_marker_image_file = $template_data->custom_marker_image_file ?? '';
				} else {
					if ( ! isset( $marker_data->custom_marker_image_file_lock ) ) {
						$custom_marker_image_file = $template_data->custom_marker_image_file ?? '';
					} else {
						$custom_marker_image_file = $marker_data->custom_marker_image_file ?? '';
					}
				}

				if ( is_numeric( $custom_marker_image_file ) ) {
					$custom_marker_image_file_url = wp_get_attachment_image_src( $custom_marker_image_file, 'full' );
					$custom_marker_image_file_url = $custom_marker_image_file_url[0] ?? $custom_marker_image_file_url;


					$icon_cat_url = $custom_marker_image_file_url;
					$icon_cat_id  = $custom_marker_image_file;
				} else {

					$icon_cat_url = $custom_marker_image_file;
					$icon_cat_id  = attachment_url_to_postid( $custom_marker_image_file );
				}
			}

			$markers['icon-image-id'] = $icon_cat_id;
			$markers['icon-image']    = $icon_cat_url;
		} else {


			if ( 'yes' === $custom_marker_use_category_image && ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$markers['icon-image-id'] = $marker_primary_category_image_id;
				$markers['icon-image']    = $marker_primary_category_image;
			} else {

				if ( isset( $marker_data->custom_marker_image_file_lock ) && $marker_data->custom_marker_image_file_lock === 'close' ) {
					$custom_marker_image_file = $template_data->custom_marker_image_file ?? '';
				} else {
					if ( ! isset( $marker_data->custom_marker_image_file_lock ) ) {
						$custom_marker_image_file = $template_data->custom_marker_image_file ?? '';
					} else {
						$custom_marker_image_file = $marker_data->custom_marker_image_file ?? '';
					}
				}

				if ( is_numeric( $custom_marker_image_file ) ) {
					$markers['icon-image-id'] = $custom_marker_image_file;
					$custom_marker_image_file = wp_get_attachment_image_src( $custom_marker_image_file, 'full' );
					$custom_marker_image_file = isset( $custom_marker_image_file[0] ) ? $custom_marker_image_file[0] : $custom_marker_image_file;
				} else {
					$markers['icon-image-id'] = attachment_url_to_postid( $custom_marker_image_file );
				}

				$markers['icon-image'] = $custom_marker_image_file;
			}
		}

		if ( isset( $marker_data->custom_marker_image_cursor_lock ) && $marker_data->custom_marker_image_cursor_lock === 'close' ) {
			$custom_marker_image_cursor = $template_data->custom_marker_image_cursor ?? 'pointer';
		} else {
			if ( isset( $marker_data->custom_marker_image_cursor_lock ) ) {
				$custom_marker_image_cursor = $marker_data->custom_marker_image_cursor ?? 'pointer';
			} else {
				$custom_marker_image_cursor = $template_data->custom_marker_image_cursor ?? 'pointer';
			}

		}


		$markers['icon-cursor'] = $custom_marker_image_cursor;


		if ( isset( $marker_data->custom_marker_image_position_lock ) && $marker_data->custom_marker_image_position_lock === 'close' ) {
			$custom_marker_image_position = $template_data->custom_marker_image_position ?? 'center';
		} else {
			if ( isset( $marker_data->custom_marker_image_position_lock ) ) {
				$custom_marker_image_position = $marker_data->custom_marker_image_position ?? 'center';
			} else {
				$custom_marker_image_position = $template_data->custom_marker_image_position ?? 'center';
			}
		}


		$markers['icon-anchor'] = $custom_marker_image_position;


		if ( isset( $marker_data->custom_marker_image_size_lock ) && $marker_data->custom_marker_image_size_lock === 'close' ) {
			$custom_marker_image_size = $template_data->custom_marker_image_size ?? '';
		} else {
			if ( isset( $marker_data->custom_marker_image_size_lock ) ) {
				$custom_marker_image_size = $marker_data->custom_marker_image_size ?? '';
			} else {
				$custom_marker_image_size = $template_data->custom_marker_image_size ?? '';
			}
		}

		if ( $custom_marker_image_size !== '' ) {
			$markers['icon-size'] = $custom_marker_image_size;
		}


		$markers['category'] = twer_build_category_classes( $marker_id ?? 0 );

	} else {
		$markers['id']         = $marker_id;
		$markers['style']      = get_post_meta( $marker_id, $prefix . 'marker_style', true );
		$markers['halo_color'] = get_post_meta( $marker_id, $prefix . 'marker_halo_color', true );
		$halo_opacity          = get_post_meta( $marker_id, $prefix . 'marker_halo_opacity', true );

		if ( ! is_numeric( $halo_opacity ) && empty( $halo_opacity ) ) {
			$halo_opacity = 0.5;
		}
		$markers['halo_opacity'] = $halo_opacity;


		$circle_marker_size = get_post_meta( $marker_id, $prefix . 'circle_marker_size', true );
		if ( ! is_numeric( $circle_marker_size ) && empty( $circle_marker_size ) ) {
			$circle_marker_size = 5;
		}
		$markers['circle-marker_size'] = $circle_marker_size;



      $border_marker_color = get_post_meta( $marker_id, $prefix . 'circle_marker_border_color', true );
      $border_use_category_color = twerGetNormalMetaCheckboxValue( get_post_meta( $marker_id, $prefix . 'circle_marker_border_use_category_color', true ) );
      if($border_use_category_color === 'yes' && $primary_category_color !== 'rgba(255, 255, 251, 1)' && $primary_category_color !== 'rgb(255, 255, 251)' && !empty($primary_category_color) && $primary_category !== '-1') {
        $border_marker_color = $primary_category_color;
      }




		$markers['circle-border_color']    = $border_marker_color;


      $marker_color = get_post_meta( $marker_id, $prefix . 'circle_marker_color', true );
      $use_category_color = twerGetNormalMetaCheckboxValue( get_post_meta( $marker_id, $prefix . 'circle_marker_use_category_color', true ) );
      if($use_category_color === 'yes' && $primary_category_color !== 'rgba(255, 255, 251, 1)' && $primary_category_color !== 'rgb(255, 255, 251)' && !empty($primary_category_color) && $primary_category !== '-1') {
        $marker_color = $primary_category_color;
      }

		$markers['circle-dotcenter_color'] = $marker_color;

		$circle_border_width               = get_post_meta( $marker_id, $prefix . 'circle_marker_border_width', true );
		if ( ! is_numeric( $circle_border_width ) && empty( $circle_border_width ) ) {
			$circle_border_width = 5;
		}
		$markers['circle-border_width'] = $circle_border_width;


		$marker_inner_size = get_post_meta( $marker_id, $prefix . 'marker_size', true );
		if ( ! is_numeric( $marker_inner_size ) && empty( $marker_inner_size ) ) {
			$marker_inner_size = 12;
		}
		$markers['inner_size'] = $marker_inner_size;


		$markers['border_color']    = get_post_meta( $marker_id, $prefix . 'marker_border_color', true );
		$markers['dotcenter_color'] = get_post_meta( $marker_id, $prefix . 'marker_dotcenter_color', true );
		$border_width               = get_post_meta( $marker_id, $prefix . 'marker_border_width', true );
		if ( ! is_numeric( $border_width ) && empty( $border_width ) ) {
			$border_width = 0;
		}
		$markers['border_width'] = $border_width;

		$corner_radius = get_post_meta( $marker_id, $prefix . 'marker_corner_radius', true );
		if ( ! is_numeric( $corner_radius ) && empty( $corner_radius ) ) {
			$corner_radius = 50;
		}
		$markers['corner_radius'] = $corner_radius;


		$corner_radius_units = get_post_meta( $marker_id, $prefix . 'marker_corner_radius_units', true );
		if ( empty( $corner_radius_units ) ) {
			$corner_radius_units = '%';
		}
		$markers['corner_radius_units'] = $corner_radius_units;


		$markers['dot_icon_show'] = (bool) twer_isset( get_post_meta( $marker_id, $prefix . 'picker_dot', true ) );
		$dot_icon_size            = get_post_meta( $marker_id, $prefix . 'dot_icon_size', true );
		if ( ! is_numeric( $dot_icon_size ) && empty( $dot_icon_size ) ) {
			$dot_icon_size = 15;
		}
		$markers['dot_icon_size']  = $dot_icon_size;
		$markers['dot_icon_color'] = get_post_meta( $marker_id, $prefix . 'dot_icon_color', true );
		$markers['dot_icon']       = get_post_meta( $marker_id, $prefix . 'dot_icon_picker', true );


		$markers['color_balloon'] = get_post_meta( $marker_id, $prefix . 'marker_color_balloon', true );
		$size_balloon             = get_post_meta( $marker_id, $prefix . 'marker_size_balloon', true );
		if ( ! is_numeric( $size_balloon ) && empty( $size_balloon ) ) {
			$size_balloon = 18;
		}
		$markers['size_balloon']         = $size_balloon;
		$markers['border_color_balloon'] = get_post_meta( $marker_id, $prefix . 'marker_border_color_balloon', true );
		$border_width_balloon            = get_post_meta( $marker_id, $prefix . 'marker_border_width_balloon', true );
		if ( ! is_numeric( $border_width_balloon ) && empty( $border_width_balloon ) ) {
			$border_width_balloon = 4;
		}
		$markers['border_width_balloon'] = $border_width_balloon;
		$markers['dot_color']            = get_post_meta( $marker_id, $prefix . 'marker_dot_color', true );
		$marker_dot_size                 = get_post_meta( $marker_id, $prefix . 'marker_dot_size', true );
		if ( ! is_numeric( $marker_dot_size ) && empty( $marker_dot_size ) ) {
			$marker_dot_size = 8;
		}
		$markers['dot_size'] = $marker_dot_size;


		$markers['color_triangle'] = get_post_meta( $marker_id, $prefix . 'marker_color_triangle', true );

		$width_triangle = get_post_meta( $marker_id, $prefix . 'marker_width_triangle', true );
		if ( ! is_numeric( $width_triangle ) && empty( $width_triangle ) ) {
			$width_triangle = 12;
		}
		$markers['width_triangle'] = $width_triangle;

		$height_triangle = get_post_meta( $marker_id, $prefix . 'marker_height_triangle', true );
		if ( ! is_numeric( $height_triangle ) && empty( $height_triangle ) ) {
			$height_triangle = 10;
		}
		$markers['height_triangle'] = $height_triangle;


		$markers['balloon_icon_show'] = (bool) twer_isset( get_post_meta( $marker_id, $prefix . 'picker', true ) );
		$balloon_icon_size            = get_post_meta( $marker_id, $prefix . 'balloon_icon_size', true );
		if ( ! is_numeric( $balloon_icon_size ) && empty( $balloon_icon_size ) ) {
			$balloon_icon_size = 15;
		}
		$markers['balloon_icon_size']  = $balloon_icon_size;
		$markers['balloon_icon_color'] = get_post_meta( $marker_id, $prefix . 'balloon_icon_color', true );
		$markers['balloon_icon']       = get_post_meta( $marker_id, $prefix . 'balloon_icon_picker', true );


		$markers['color']  = get_post_meta( $marker_id, $prefix . 'marker_color', true );
		$markers['latlng'] = get_post_meta( $marker_id, $prefix . 'marker_latlng', true );


		$marker_primary_category                   = get_post_meta( $marker_id, '_treweler_marker_primary_category', true );
		$marker_primary_category_image_id          = get_term_meta( $marker_primary_category, '_treweler_map_category_thumbnail_id', true );
		$marker_primary_category_image_id_featured = get_term_meta( $marker_primary_category, '_treweler_map_category_thumbnail_id_featured', true );


		$marker_use_category_image       = get_post_meta( $marker_id, $prefix . 'marker_use_category_image', true );
		$marker_use_category_image       = twerGetNormalMetaCheckboxValue( $marker_use_category_image );
		$marker_custom_featured_category = (int) get_post_meta( $marker_id, $prefix . 'marker_custom_featured_category', true );


		if ( 'yes' === $marker_use_category_image && ! empty( $marker_custom_featured_category ) && $marker_custom_featured_category !== - 1 && has_term( $marker_custom_featured_category, 'map-category', $marker_id ) ) {
			if ( ! empty( $marker_primary_category_image_id_featured ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id_featured );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );
			} elseif ( ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );
			} else {
				$marker_primary_category_image = get_post_meta( $marker_id, $prefix . 'thumbnail_id', true );
				if ( is_numeric( $marker_primary_category_image ) ) {
					$marker_primary_category_image = wp_get_attachment_image_src( $marker_primary_category_image, 'full' );
					$marker_primary_category_image = $marker_primary_category_image[0] ?? $marker_primary_category_image;
				}
			}

			$markers['icon'] = $marker_primary_category_image;
		} else {

			if ( 'yes' === $marker_use_category_image && ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$markers['icon'] = $marker_primary_category_image;
			} else {
				$thumbnail_id = get_post_meta( $marker_id, $prefix . 'thumbnail_id', true );
				if ( is_numeric( $thumbnail_id ) ) {
					$thumbnail_id = wp_get_attachment_image_src( $thumbnail_id, 'full' );
					$thumbnail_id = $thumbnail_id[0] ?? $thumbnail_id;
				}
				$markers['icon'] = $thumbnail_id;
			}
		}


		$markers['cursor']     = get_post_meta( $marker_id, $prefix . 'marker_cursor', true );
		$markers['anchor']     = get_post_meta( $marker_id, $prefix . 'marker_position', true );
		$markers['size']       = get_post_meta( $marker_id, $prefix . 'marker_icon_size', true );
		$markers['markerSize'] = get_post_meta( $marker_id, $prefix . 'marker_img_size', true ) ?? 0;


		$custom_marker_use_category_image = get_post_meta( $marker_id, $prefix . 'custom_marker_use_category_image', true );
		$custom_marker_use_category_image = twerGetNormalMetaCheckboxValue( $custom_marker_use_category_image );

		$marker_performance_custom_featured_category = (int) get_post_meta( $marker_id, $prefix . 'marker_performance_custom_featured_category', true );


		if ( 'yes' === $custom_marker_use_category_image && ! empty( $marker_performance_custom_featured_category ) && $marker_performance_custom_featured_category !== - 1 && has_term( $marker_performance_custom_featured_category, 'map-category', $marker_id ) ) {
			if ( ! empty( $marker_primary_category_image_id_featured ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id_featured );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$icon_cat_id  = $marker_primary_category_image_id_featured;
				$icon_cat_url = $marker_primary_category_image;
			} elseif ( ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$icon_cat_id  = $marker_primary_category_image_id;
				$icon_cat_url = $marker_primary_category_image;
			} else {
				$custom_marker_image_file = get_post_meta( $marker_id, $prefix . 'custom_marker_image_file', true );
				if ( is_numeric( $custom_marker_image_file ) ) {
					$custom_marker_image_file_url = wp_get_attachment_image_src( $custom_marker_image_file, 'full' );
					$icon_cat_id                  = $custom_marker_image_file;
					$icon_cat_url                 = $custom_marker_image_file_url[0] ?? $custom_marker_image_file_url;
				} else {
					$icon_cat_id  = attachment_url_to_postid( $custom_marker_image_file );
					$icon_cat_url = $custom_marker_image_file;
				}
			}


			$markers['icon-image-id'] = $icon_cat_id;
			$markers['icon-image']    = $icon_cat_url;
		} else {

			if ( 'yes' === $custom_marker_use_category_image && ! empty( $marker_primary_category_image_id ) ) {
				$marker_primary_category_image = wp_get_attachment_thumb_url( $marker_primary_category_image_id );
				$marker_primary_category_image = str_replace( ' ', '%20', $marker_primary_category_image );

				$markers['icon-image-id'] = $marker_primary_category_image_id;
				$markers['icon-image']    = $marker_primary_category_image;
			} else {
				$custom_marker_image_file = get_post_meta( $marker_id, $prefix . 'custom_marker_image_file', true );
				if ( is_numeric( $custom_marker_image_file ) ) {
					$markers['icon-image-id'] = $custom_marker_image_file;
					$custom_marker_image_file = wp_get_attachment_image_src( $custom_marker_image_file, 'full' );
					$custom_marker_image_file = isset( $custom_marker_image_file[0] ) ? $custom_marker_image_file[0] : $custom_marker_image_file;
				} else {
					$markers['icon-image-id'] = attachment_url_to_postid( $custom_marker_image_file );
				}
				$markers['icon-image'] = $custom_marker_image_file;
			}
		}


		$markers['icon-anchor'] = get_post_meta( $marker_id, $prefix . 'custom_marker_image_position', true );
		$icon_custom_size       = get_post_meta( $marker_id, $prefix . 'custom_marker_image_size', true );
		if ( $icon_custom_size !== '' ) {
			$markers['icon-size'] = (float) $icon_custom_size;
		}

		$markers['icon-cursor'] = get_post_meta( $marker_id, $prefix . 'custom_marker_image_cursor', true );

		$markers['category'] = twer_build_category_classes( $marker_id ?? 0 );
	}


	return $markers;
}

function twer_get_popups( int $map_id, array $args = [] ) {
	$category = $args['category'] ?? '';
	$cache    = $args['cache'] ?? false;


	$markers       = twer_get_markers_ids_for_map( $map_id );
	$result_output = [];
	if ( ! empty( $markers ) ) {
		foreach ( $markers as $marker_id ) {
			if ( ! empty( $category ) && ! has_term( $category, 'map-category', $marker_id ) ) {
				continue;
			}

			if ( $cache ) {
				$marker_feature_meta = get_post_meta( $marker_id, '_treweler_marker_popup_feature', true );
				$feature             = ! empty( $marker_feature_meta ) ? $marker_feature_meta : twer_get_marker_raw_feature( $marker_id, 'popup' );
			} else {
				$feature = twer_get_marker_raw_feature( $marker_id, 'popup' );
			}

			$result_output[ $marker_id ] = $feature;

		}
	}

	return $result_output;
}


function twer_get_marker_raw_feature( int $marker_id, string $type = 'marker' ): array {

	$uploads_dir    = wp_upload_dir();
	$upload_baseurl = $uploads_dir['baseurl'];

	$marker           = twer_marker_prepare( $marker_id );
	$marker_meta_data = twer_get_data( $marker_id );

	$template_data    = [];
	$current_template = isset( $marker_meta_data->templates ) ? $marker_meta_data->templates : 'none';

	if ( 'none' !== $current_template && ! empty( $current_template ) && 'publish' === get_post_status( $current_template ) ) {
		$template_data = twerTemplateMetaDiff( twer_get_data( $current_template ) );
	}


	if ( ! empty( (array) $template_data ) ) {

      $marker_meta_data_marker = $marker_meta_data->marker ?? [];
      $template_data_template    = $template_data->template ?? [];

      $marker_meta_data_popup_display_breakpoint = $marker_meta_data_marker['popup_display_breakpoint'] ?? '';
      $template_data_popup_display_breakpoint    = $template_data_template['popup_display_breakpoint'] ?? '';


      $marker_meta_data_offset_breakpoint = $marker_meta_data_marker['offset_breakpoint'] ?? '';
      $template_data_offset_breakpoint    = $template_data_template['offset_breakpoint'] ?? '';

		$marker_meta_data_popup_position = $marker_meta_data->popup_position ?? 'above';
		$template_data_popup_position    = $template_data->popup_position ?? 'above';

		$marker_meta_data_popup_position_options = $marker_meta_data->popup_position_options ?? 'top_left';
		$template_data_popup_position_options    = $template_data->popup_position_options ?? 'top_left';

		$marker_meta_data_popup_offset = $marker_meta_data->popup_offset ?? [ 'x' => 0, 'y' => 0 ];
		$template_data_popup_offset    = $template_data->popup_offset ?? [ 'x' => 0, 'y' => 0 ];


		$marker_open_on_settings          = $marker_meta_data->popup_open_group;
		$marker_template_open_on_settings = $template_data->popup_open_group;


		$marker_meta_data_popup_image = $marker_meta_data->popup_image;
		$template_data_popup_image    = $template_data->popup_image;


		$marker_meta_data_popup_image_position = $marker_meta_data->popup_image_position;
		$template_data_popup_image_position    = $template_data->popup_image_position;


		$marker_meta_data_popup_image_width = $marker_meta_data->popup_image_width;
		$template_data_popup_image_width    = $template_data->popup_image_width;


		$marker_meta_data_popup_size = $marker_meta_data->popup_size;
		$template_data_popup_size    = $template_data->popup_size;


		$marker_meta_data_marker_click_offset = $marker_meta_data->marker_click_offset;
		$template_data_marker_click_offset    = $template_data->marker_click_offset;


		$marker_meta_data = twerTemplateMerge( $marker_meta_data, $template_data );


      $lock_stat_popup_display_breakpoint = get_post_meta( $marker_id, '_treweler_marker_popup_display_breakpoint_lock', true );

      $marker_meta_data->marker['popup_display_breakpoint'] = $lock_stat_popup_display_breakpoint === 'open' ? $marker_meta_data_popup_display_breakpoint : $template_data_popup_display_breakpoint;


      $lock_stat_offset_breakpoint = get_post_meta( $marker_id, '_treweler_marker_offset_breakpoint_lock', true );

      $marker_meta_data->marker['offset_breakpoint'] = $lock_stat_offset_breakpoint === 'open' ? $marker_meta_data_offset_breakpoint : $template_data_offset_breakpoint;



		$lock_stat_open_on      = get_post_meta( $marker_id, '_treweler_popup_open_group_open_on_lock', true );
		$lock_stat_open_default = get_post_meta( $marker_id, '_treweler_popup_open_group_open_default_lock', true );


		$marker_meta_data->popup_open_group['open_on']      = $lock_stat_open_on === 'open' ? $marker_open_on_settings['open_on'] : $marker_template_open_on_settings['open_on'];
		$marker_meta_data->popup_open_group['open_default'] = $lock_stat_open_default === 'open' ? $marker_open_on_settings['open_default'] : $marker_template_open_on_settings['open_default'];

		$lock_stat_popup_image         = get_post_meta( $marker_id, '_treweler_popup_image_lock', true );
		$marker_meta_data->popup_image = $lock_stat_popup_image === 'open' ? $marker_meta_data_popup_image : $template_data_popup_image;


		$lock_stat_popup_position         = get_post_meta( $marker_id, '_treweler_popup_position_lock', true );
		$marker_meta_data->popup_position = $lock_stat_popup_position === 'open' ? $marker_meta_data_popup_position : $template_data_popup_position;


		$lock_stat_popup_position_options         = get_post_meta( $marker_id, '_treweler_popup_position_options_lock', true );
		$marker_meta_data->popup_position_options = $lock_stat_popup_position_options === 'open' ? $marker_meta_data_popup_position_options : $template_data_popup_position_options;


		$lock_stat_popup_offset_y = get_post_meta( $marker_id, '_treweler_popup_offset_y_lock', true );
		$lock_stat_popup_offset_x = get_post_meta( $marker_id, '_treweler_popup_offset_x_lock', true );

		$marker_meta_data->popup_offset['y'] = $lock_stat_popup_offset_y === 'open' ? $marker_meta_data_popup_offset['y'] : $template_data_popup_offset['y'];
		$marker_meta_data->popup_offset['x'] = $lock_stat_popup_offset_x === 'open' ? $marker_meta_data_popup_offset['x'] : $template_data_popup_offset['x'];


		$lock_stat_popup_image_position         = get_post_meta( $marker_id, '_treweler_popup_image_position_lock', true );
		$marker_meta_data->popup_image_position = $lock_stat_popup_image_position === 'open' ? $marker_meta_data_popup_image_position : $template_data_popup_image_position;


		$lock_stat_popup_image_width         = get_post_meta( $marker_id, '_treweler_popup_image_width_lock', true );
		$marker_meta_data->popup_image_width = $lock_stat_popup_image_width === 'open' ? $marker_meta_data_popup_image_width : $template_data_popup_image_width;


		$lock_stat_popup_size_height = get_post_meta( $marker_id, '_treweler_popup_size_height_lock', true );
		$lock_stat_popup_size_width  = get_post_meta( $marker_id, '_treweler_popup_size_width_lock', true );

		$marker_meta_data->popup_size['height'] = $lock_stat_popup_size_height === 'open' ? $marker_meta_data_popup_size['height'] : $template_data_popup_size['height'];
		$marker_meta_data->popup_size['width']  = $lock_stat_popup_size_width === 'open' ? $marker_meta_data_popup_size['width'] : $template_data_popup_size['width'];


		$lock_stat_marker_click_offset_top    = get_post_meta( $marker_id, '_treweler_marker_click_offset_top_lock', true );
		$lock_stat_marker_click_offset_bottom = get_post_meta( $marker_id, '_treweler_marker_click_offset_bottom_lock', true );
		$lock_stat_marker_click_offset_left   = get_post_meta( $marker_id, '_treweler_marker_click_offset_left_lock', true );
		$lock_stat_marker_click_offset_right  = get_post_meta( $marker_id, '_treweler_marker_click_offset_right_lock', true );

		$marker_meta_data->marker_click_offset['top']    = $lock_stat_marker_click_offset_top === 'open' ? $marker_meta_data_marker_click_offset['top'] : $template_data_marker_click_offset['top'];
		$marker_meta_data->marker_click_offset['bottom'] = $lock_stat_marker_click_offset_bottom === 'open' ? $marker_meta_data_marker_click_offset['bottom'] : $template_data_marker_click_offset['bottom'];
		$marker_meta_data->marker_click_offset['left']   = $lock_stat_marker_click_offset_left === 'open' ? $marker_meta_data_marker_click_offset['left'] : $template_data_marker_click_offset['left'];
		$marker_meta_data->marker_click_offset['right']  = $lock_stat_marker_click_offset_right === 'open' ? $marker_meta_data_marker_click_offset['right'] : $template_data_marker_click_offset['right'];

	}


// Check marker clustering settings
	$enable_marker_cluster = isset( $marker_meta_data->marker_enable_clustering ) ? $marker_meta_data->marker_enable_clustering : true;
	if ( is_array( $enable_marker_cluster ) ) {
		$enable_marker_cluster = true;
	}
	if ( empty( $enable_marker_cluster ) ) {
		$enable_marker_cluster = false;
	}

// Check marker click on center settings
	$enable_center_on_click = isset( $marker_meta_data->marker_enable_center_on_click ) ? $marker_meta_data->marker_enable_center_on_click : true;
	if ( is_array( $enable_center_on_click ) ) {
		$enable_center_on_click = true;
	}
	if ( empty( $enable_center_on_click ) ) {
		$enable_center_on_click = false;
	}


	$markerOpenLinkByClick     = isset( $marker_meta_data->marker_open_link_by_click ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->marker_open_link_by_click ) : 'no';
	$markerLinkUrl             = isset( $marker_meta_data->marker_link['url'] ) ? $marker_meta_data->marker_link['url'] : '';
	$markerLinkOpenInNewWindow = isset( $marker_meta_data->marker_link['target'] ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->marker_link['target'] ) : 'no';

	$markerLink = [
		'enable' => false
	];
	if ( ! empty( $markerLinkUrl ) && 'yes' === $markerOpenLinkByClick ) {
		$markerLink = [
			'enable'          => true,
			'url'             => $markerLinkUrl,
			'openInNewWindow' => 'yes' === $markerLinkOpenInNewWindow
		];
	}

	$marker_hide_in_locator = isset( $marker_meta_data->marker_hide_in_locator ) ? $marker_meta_data->marker_hide_in_locator : false;
	if ( is_array( $marker_hide_in_locator ) ) {
		$marker_hide_in_locator = true;
	}
	if ( empty( $marker_hide_in_locator ) ) {
		$marker_hide_in_locator = false;
	}

	$marker_ignore_filters = isset( $marker_meta_data->marker_ignore_filters ) ? $marker_meta_data->marker_ignore_filters : false;
	if ( is_array( $marker_ignore_filters ) ) {
		$marker_ignore_filters = true;
	}
	if ( empty( $marker_ignore_filters ) ) {
		$marker_ignore_filters = false;
	}


	$marker_ignore_radius_filter = isset( $marker_meta_data->marker_ignore_radius_filter ) ? $marker_meta_data->marker_ignore_radius_filter : false;
	if ( is_array( $marker_ignore_radius_filter ) ) {
		$marker_ignore_radius_filter = true;
	}
	if ( empty( $marker_ignore_radius_filter ) ) {
		$marker_ignore_radius_filter = false;
	}

	$marker_click_offset = isset( $marker_meta_data->marker_click_offset ) ? $marker_meta_data->marker_click_offset : [
		'top'    => 0,
		'bottom' => 0,
		'left'   => 0,
		'right'  => 0
	];


	if ( empty( $marker_click_offset['top'] ) && ! is_numeric( $marker_click_offset['top'] ) ) {
		$marker_click_offset['top'] = 0;
	}
	if ( empty( $marker_click_offset['bottom'] ) && ! is_numeric( $marker_click_offset['bottom'] ) ) {
		$marker_click_offset['bottom'] = 0;
	}

	if ( empty( $marker_click_offset['left'] ) && ! is_numeric( $marker_click_offset['left'] ) ) {
		$marker_click_offset['left'] = 0;
	}
	if ( empty( $marker_click_offset['right'] ) && ! is_numeric( $marker_click_offset['right'] ) ) {
		$marker_click_offset['right'] = 0;
	}

	$marker_label         = [];
	$marker_enable_labels = isset( $marker_meta_data->marker_enable_labels ) ? $marker_meta_data->marker_enable_labels : false;
	if ( $marker['style'] !== 'circle' && $marker['style'] !== 'custom-performance' ) {
		// Check marker labels settings
		if ( is_array( $marker_enable_labels ) ) {
			$marker_enable_labels = true;
		}
		if ( empty( $marker_enable_labels ) ) {
			$marker_enable_labels = false;
		}
		if ( $marker_enable_labels ) {

			$marker_label['description'] = isset( $marker_meta_data->label_description ) ? nl2br( $marker_meta_data->label_description ) : '';
			$marker_label['position']    = isset( $marker_meta_data->label_position ) ? $marker_meta_data->label_position : 'left';
			$marker_label['font_color']  = isset( $marker_meta_data->label_font_color ) ? $marker_meta_data->label_font_color : '#000';
			$marker_label['font_size']   = isset( $marker_meta_data->label_font_size ) ? $marker_meta_data->label_font_size : '12';
			if ( ! is_numeric( $marker_label['font_size'] ) && empty( $marker_label['font_size'] ) ) {
				$marker_label['font_size'] = '12';
			}


			$label_has_bg = isset( $marker_meta_data->label_has_bg ) ? $marker_meta_data->label_has_bg : true;
			if ( is_array( $label_has_bg ) ) {
				$label_has_bg = true;
			}
			if ( empty( $label_has_bg ) ) {
				$label_has_bg = false;
			}

			$marker_label['label_has_bg'] = $label_has_bg;
			$label_border_radius          = isset( $marker_meta_data->label_border_radius ) ? $marker_meta_data->label_border_radius : '0';

			if ( empty( $label_border_radius ) && ! is_numeric( $label_border_radius ) ) {
				$label_border_radius = 0;
			}
			$marker_label['label_border_radius'] = $label_border_radius;


			$label_padding = isset( $marker_meta_data->label_padding ) ? $marker_meta_data->label_padding : [
				'top'    => 8,
				'bottom' => 6,
				'left'   => 17,
				'right'  => 17
			];
			if ( empty( $label_padding['top'] ) && ! is_numeric( $label_padding['top'] ) ) {
				$label_padding['top'] = 8;
			}
			if ( empty( $label_padding['bottom'] ) && ! is_numeric( $label_padding['bottom'] ) ) {
				$label_padding['bottom'] = 6;
			}

			if ( empty( $label_padding['left'] ) && ! is_numeric( $label_padding['left'] ) ) {
				$label_padding['left'] = 17;
			}
			if ( empty( $label_padding['right'] ) && ! is_numeric( $label_padding['right'] ) ) {
				$label_padding['right'] = 17;
			}
			$marker_label['label_padding'] = $label_padding;

			$marker_label['font_weight']    = isset( $marker_meta_data->label_font_weight ) ? $marker_meta_data->label_font_weight : '400';
			$marker_label['letter_spacing'] = isset( $marker_meta_data->label_letter_spacing ) ? $marker_meta_data->label_letter_spacing : '0';
			if ( ! is_numeric( $marker_label['letter_spacing'] ) && empty( $marker_label['letter_spacing'] ) ) {
				$marker_label['letter_spacing'] = '0';
			}

			$marker_label['line_height'] = isset( $marker_meta_data->label_line_height ) ? $marker_meta_data->label_line_height : '1.3';
			if ( ! is_numeric( $marker_label['line_height'] ) && empty( $marker_label['line_height'] ) ) {
				$marker_label['line_height'] = '1.3';
			}
			$marker_label['margin'] = isset( $marker_meta_data->label_margin ) ? $marker_meta_data->label_margin : '5';
			if ( ! is_numeric( $marker_label['margin'] ) && empty( $marker_label['margin'] ) ) {
				$marker_label['margin'] = '5';
			}
		}
	}


	$open_default = false;
	$openby       = 'always_open';
	if ( ! empty( $marker_meta_data->popup_show ) ) {
		$openby       = $marker_meta_data->popup_open_group['open_on'];
		$open_default = (bool) $marker_meta_data->popup_open_group['open_default'];
	}


// Check if marker hide or not
	$marker_enable = isset( $marker_meta_data->marker_hide ) ? $marker_meta_data->marker_hide : false;
	if ( is_array( $marker_enable ) ) {
		$marker_enable = true;
	}
	if ( empty( $marker_enable ) ) {
		$marker_enable = false;
	}

	$latlng_1 = isset( $marker['latlng'][1] ) ? (float) $marker['latlng'][1] : 0;
	$latlng_0 = isset( $marker['latlng'][0] ) ? (float) $marker['latlng'][0] : 0;


	$terms_marker     = get_the_terms( $marker_id, 'map-category' );
	$cats_marker      = [];
	$all_terms_marker = twer_get_taxonomy_hierarchy( 'map-category' );

	if ( $all_terms_marker ) {
		$sorted_terms = twer_sort_terms_by_level( $all_terms_marker );
		if ( $sorted_terms && $terms_marker ) {
			foreach ( $sorted_terms as $slug_key => $slug ) {
				foreach ( $terms_marker as $current_term ) {
					if ( $slug === $current_term->slug ) {
						$cats_marker[ $slug_key ] = [ 'term_id' => $current_term->term_id, 'name' => esc_html( $current_term->name ), 'slug' => $current_term->slug ];
						break;
					}
				}
			}
		}
	}


	$props = [
		'coordinates'              => [ $latlng_1, $latlng_0 ],
		'title'                    => sanitize_text_field( get_the_title( $marker_id ) ),
		'id'                       => $marker_id,
		'type'                     => $marker['style'],
		'openby'                   => $openby,
		'allowMarkerCluster'       => $enable_marker_cluster,
		'allowMarkerCenterOnClick' => $enable_center_on_click,
		'markerLink'               => $markerLink,
		'hideInLocator'            => $marker_hide_in_locator,
		'ignoreFilters'            => $marker_ignore_filters,
		'ignoreRadiusFilter'       => $marker_ignore_radius_filter,
		'markerClickOffset'        => $marker_click_offset,
        'offset_breakpoint' =>   isset($marker_meta_data->marker['offset_breakpoint']) ? (int) $marker_meta_data->marker['offset_breakpoint'] : '',
		'category'                 => wp_get_post_terms( $marker_id, 'map-category', array( 'fields' => 'ids' ) ),
		'cat_ids'                  => wp_get_post_terms( $marker_id, 'map-category', array( 'fields' => 'ids' ) ),
		'cats_names'               => $cats_marker,
		'categoryClasses'          => esc_js( twer_build_category_classes( $marker_id ?? 0, 'id', ' ' ) ),
	];
	if ( $marker['style'] !== 'circle' && $marker['style'] !== 'custom-performance' ) {
		$props += [
			'cursor'            => ! empty( $marker['cursor'] ) ? esc_js( $marker['cursor'] ) : 'pointer',
			'markerLabelEnable' => $marker_enable_labels,
			'label'             => $marker_label,
			'markerHide'        => $marker_enable,
		];
	}

	if ( $openby === 'hover' || $openby === 'click' ) {
		$props['openDefault'] = $open_default;
	}

	switch ( $marker['style'] ) {
		case 'custom' :
			$props += [
				'icon'       => esc_js( $marker['icon'] ),
				'anchor'     => esc_js( $marker['anchor'] ),
				'size'       => esc_js( $marker['size'] ),
				'markerSize' => esc_js( $marker['markerSize'] )
			];
			break;
		case 'circle' :
			$props += [
				'circle-color'        => $marker['circle-dotcenter_color'],
				'circle-radius'       => (int) $marker['circle-marker_size'],
				'circle-stroke-color' => $marker['circle-border_color'],
				'circle-stroke-width' => (int) $marker['circle-border_width'],
			];
			break;
		case 'custom-performance' :
			$props += [
				'icon-image-id'  => (int) $marker['icon-image-id'],
				'icon-image'     => 'image-' . $marker['icon-image-id'],
				'icon-image-url' => $marker['icon-image'],
				'icon-anchor'    => $marker['icon-anchor'],
				'icon-cursor'    => $marker['icon-cursor'],
			];
			if ( isset( $marker['icon-size'] ) && $marker['icon-size'] !== '' ) {
				$props['icon-size'] = (float) $marker['icon-size'];
			}
			break;
		default:
			$props += [
				'color'                => esc_js( $marker['color'] ),
				'halo_color'           => esc_js( $marker['halo_color'] ),
				'halo_opacity'         => esc_js( $marker['halo_opacity'] ),
				'inner_size'           => esc_js( $marker['inner_size'] ),
				'dotcenter_color'      => esc_js( $marker['dotcenter_color'] ),
				'border_color'         => esc_js( $marker['border_color'] ),
				'border_width'         => esc_js( $marker['border_width'] ),
				'corner_radius'        => esc_js( $marker['corner_radius'] ),
				'corner_radius_units'  => esc_js( $marker['corner_radius_units'] ),
				'color_balloon'        => esc_js( $marker['color_balloon'] ),
				'size_balloon'         => esc_js( $marker['size_balloon'] ),
				'border_color_balloon' => esc_js( $marker['border_color_balloon'] ),
				'border_width_balloon' => esc_js( $marker['border_width_balloon'] ),
				'dot_color'            => esc_js( $marker['dot_color'] ),
				'dot_size'             => esc_js( $marker['dot_size'] ),


				'color_triangle'  => esc_js( $marker['color_triangle'] ),
				'height_triangle' => esc_js( $marker['height_triangle'] ),
				'width_triangle'  => esc_js( $marker['width_triangle'] ),


				'balloon_icon_size'  => esc_js( $marker['balloon_icon_size'] ),
				'balloon_icon_color' => esc_js( $marker['balloon_icon_color'] ),
				'balloon_icon'       => esc_js( $marker['balloon_icon'] ),
				'balloon_icon_show'  => esc_js( $marker['balloon_icon_show'] ),

				'dot_icon_size'  => esc_js( $marker['dot_icon_size'] ),
				'dot_icon_color' => esc_js( $marker['dot_icon_color'] ),
				'dot_icon'       => esc_js( $marker['dot_icon'] ),
				'dot_icon_show'  => esc_js( $marker['dot_icon_show'] ),
			];
			break;
	}

	$feature_result = [];
	if ( $type === 'marker' ) {
		$feature_result = [
			'type'       => 'Feature',
			'geometry'   => [
				'type'        => 'Point',
				'coordinates' => [ $latlng_1, $latlng_0 ]
			],
			'properties' => $props
		];
	}

	if ( $type === 'card' ) {
		$mapMarkerId   = $marker_id;
		$markerDetails = [];

		if ( isset( $marker_meta_data->popup_image ) ) {
			$popupImage  = $marker_meta_data->popup_image;
			$popupImages = [];
			if ( ! filter_var( $popupImage, FILTER_VALIDATE_URL ) ) {
				$popup_image_val = explode( ',', $popupImage );
				if ( ! empty( $popup_image_val ) && is_array( $popup_image_val ) ) {
					foreach ( $popup_image_val as $popup_image_value ) {
						$attach_url      = wp_get_attachment_image_url( $popup_image_value, apply_filters( 'twer_card_image_size', 'large' ) );
						$attach_url_full = wp_get_attachment_image_url( $popup_image_value, 'full' );
						$attach_caption  = wp_get_attachment_caption( $popup_image_value );
						if ( ! empty( $attach_url ) ) {
							$popupImages[] = [
								'url'     => str_replace( $upload_baseurl, '', $attach_url ),
								'urlFull' => str_replace( $upload_baseurl, '', $attach_url_full ),
								'caption' => $attach_caption
							];
						}
					}
				}
			} else {
				$popupImages[] = [
					'url'     => str_replace( $upload_baseurl, '', $popupImage ),
					'urlFull' => str_replace( $upload_baseurl, '', $popupImage ),
					'caption' => ''
				];
			}

			if ( ! empty( $popupImages ) ) {

				$markerDetails['imageTotalNumber'] = count( $popupImages );
				$markerDetails['imageUrl']         = $popupImages['0']['url'];
				$markerDetails['imageUrlFull']     = $popupImages['0']['urlFull'];
				$markerDetails['imageCaption']     = $popupImages['0']['caption'];
				$markerDetails['imagePlace']       = get_the_title( $mapMarkerId );
				$markerDetails['hasImage']         = true;
			}


			$galleryIsShow = isset( $marker_meta_data->popup_gallery_show ) ? (bool) $marker_meta_data->popup_gallery_show : false;

			if ( $galleryIsShow ) {
				$placeData = [ '', '' ];


				foreach ( $popupImages as $gallery_image_key => $gallery_image ) {
					if ( $gallery_image_key === 0 ) {
						continue;
					}

					$markerDetails['gallery'][] = [
						'url'     => esc_url( $gallery_image['url'] ),
						'urlFull' => esc_url( $gallery_image['urlFull'] ),
						'caption' => esc_attr( $gallery_image['caption'] ),
						'place'   => esc_attr( implode( ', ', $placeData ) )
					];
				}


			}
		}

		if ( isset( $marker_meta_data->popup_gallery_show ) ) {
			$markerDetails['hasGallery'] = (bool) $marker_meta_data->popup_gallery_show;
		}


		$hideInLocator      = isset( $marker_meta_data->marker_hide_in_locator ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->marker_hide_in_locator ) : 'no';
		$ignoreFilters      = isset( $marker_meta_data->marker_ignore_filters ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->marker_ignore_filters ) : 'no';
		$ignoreRadiusFilter = isset( $marker_meta_data->marker_ignore_radius_filter ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->marker_ignore_radius_filter ) : 'no';

		$feature_result = wp_parse_args( $markerDetails, [
			'coordinates'        => [ $latlng_1, $latlng_0 ],
			'date'               => [
				'created' => get_post_field( 'post_date', $mapMarkerId )
			],
			'markerTitle'        => get_the_title( $mapMarkerId ),
			'order'              => get_post_field( 'menu_order', $mapMarkerId ),
			'markerId'           => $mapMarkerId,
			'imageUrl'           => '',
			'imageUrlFull'       => '',
			'gallery'            => [],
			'hasImage'           => false,
			'imagePlace'         => '',
			'imageTotalNumber'   => 0,
			'hideInLocator'      => $hideInLocator,
			'ignoreFilters'      => $ignoreFilters,
			'ignoreRadiusFilter' => $ignoreRadiusFilter,
			'hasGallery'         => false,
			'markerClickOffset'  => $marker_click_offset,
            'offset_breakpoint' =>   isset($marker_meta_data->marker['offset_breakpoint']) ? (int) $marker_meta_data->marker['offset_breakpoint'] : '',
			'cf'                 => twerGetCustomFieldsForMarker( $mapMarkerId, 'locator_preview' ),
		] );
	}

	if ( $type === 'popup' ) {

		$popupCustomFields = twerGetCustomFieldsForMarker( $marker_id );

		$popup_settings = [
			'enable' => false
		];

		if ( ! empty( $marker_meta_data->popup_show ) ) {
			$popup_settings['enable'] = true;


			$popup_settings['coordinates'] = [ $latlng_1, $latlng_0 ];

            $popup_settings['display_breakpoint'] = isset($marker_meta_data->marker['popup_display_breakpoint']) ? $marker_meta_data->marker['popup_display_breakpoint'] : '';

			$openby       = $marker_meta_data->popup_open_group['open_on'];
			$open_default = (bool) $marker_meta_data->popup_open_group['open_default'];

			$popup_image = [];
			$popup_class = [ '' ];


			$popup_head    = isset( $marker_meta_data->popup_heading ) ? trim( $marker_meta_data->popup_heading ) : '';
			$popup_subhead = isset( $marker_meta_data->popup_subheading ) ? trim( $marker_meta_data->popup_subheading ) : '';

			if ( $marker_meta_data->popup_image ) {

				$image_width = '';
				if ( 'right' === $marker_meta_data->popup_image_position && is_numeric( $marker_meta_data->popup_image_width ) ) {
					$image_width = (int) $marker_meta_data->popup_image_width;
				}

				$gallery_indicate        = '';
				$popup_handler_start_tag = 'div';
				$popup_handler_end_tag   = '</div>';
				$popup_image_val         = isset( $marker_meta_data->popup_image ) ? $marker_meta_data->popup_image : '';
				$gallery_images          = [];


				if ( TWER_OLD_POPUP_FIELDS ) {
					$place_data = [];

					if ( ! empty( $popup_head ) ) {
						$place_data[] = $popup_head;
					}
					if ( ! empty( $popup_subhead ) ) {
						$place_data[] = $popup_subhead;
					}

				} else {
					$place_data = get_the_title( $marker_id );
				}


				if ( ! filter_var( $popup_image_val, FILTER_VALIDATE_URL ) ) {
					$popup_image_val = explode( ',', $popup_image_val );

					if ( ! empty( $popup_image_val ) && is_array( $popup_image_val ) ) {


						foreach ( $popup_image_val as $popup_image_value ) {
							$attach_url      = wp_get_attachment_image_url( $popup_image_value, apply_filters( 'twer_popup_image_size', 'large' ) );
							$attach_full_url = wp_get_attachment_image_url( $popup_image_value, 'full' );
							$attach_caption  = wp_get_attachment_caption( $popup_image_value );
							if ( ! empty( $attach_url ) ) {
								$gallery_images[] = [
									'url'     => str_replace( $upload_baseurl, '', $attach_url ),
									'fullUrl' => str_replace( $upload_baseurl, '', $attach_full_url ),
									'caption' => $attach_caption
								];
							}
						}

						if ( ! empty( $marker_meta_data->popup_gallery_show ) ) {
							$gallery_indicate = count( $gallery_images );

							if ( TWER_OLD_POPUP_FIELDS ) {
								$popup_handler_start_tag = 'a';
								$place_data              = esc_attr( implode( ', ', $place_data ) );
							} else {
								$popup_handler_start_tag = 'a';
								$place_data              = esc_attr( $place_data );
							}
							$popup_handler_end_tag = '</a>';


						}


					}
				} else {
					$gallery_images[] = [
						'url'     => str_replace( $upload_baseurl, '', $popup_image_val ),
						'fullUrl' => str_replace( $upload_baseurl, '', $popup_image_val ),
						'caption' => ''
					];
				}


				$gallery_images_html = [];
				if ( count( $gallery_images ) > 1 && ! empty( $marker_meta_data->popup_gallery_show ) ) {
					foreach ( $gallery_images as $gallery_image_key => $gallery_image ) {
						if ( $gallery_image_key === 0 ) {
							continue;
						}

						$gallery_images_html[] = [
							'url'     => str_replace( $upload_baseurl, '', $gallery_image['url'] ),
							'fullUrl' => str_replace( $upload_baseurl, '', $gallery_image['fullUrl'] ),
							'caption' => $gallery_image['caption'],
						];
					}
				}


				$popup_image   = [
					'wrap'      => $popup_handler_start_tag,
					'width'     => $image_width,
					'url'       => esc_url( $gallery_images[0]['url'] ),
					'fullUrl'   => esc_url( $gallery_images[0]['fullUrl'] ),
					'caption'   => esc_attr( $gallery_images[0]['caption'] ),
					'place'     => $place_data,
					'galleryId' => 'gallery-' . $marker_id,
					'counter'   => $gallery_indicate,
					'items'     => $gallery_images_html
				];
				$popup_class[] = 'twer-popup--image-yes';
				$popup_class[] = 'twer-popup--image-align-' . $marker_meta_data->popup_image_position;
			} else {
				$popup_class[] = 'twer-popup--image-no';
			}
			$popup_class[] = 'twer-popup--style-' . $marker_meta_data->popup_style;

			if ( isset( $marker_meta_data->popup_content_align ) ) {
				$popup_class[] = 'twer-popup--align-' . $marker_meta_data->popup_content_align;
			}


			if ( TWER_OLD_POPUP_FIELDS ) {
				$popup_class[] = 'twer-popup--custom-fields-yes';
			}

			$headingPopup  = ! empty( $marker_meta_data->popup_heading ) ?: get_the_title( $marker_id );
			$popup_class[] = $headingPopup ? 'twer-popup--heading-yes' : 'twer-popup--heading-no';
			$popup_class[] = ! empty( $marker_meta_data->popup_subheading ) ? 'twer-popup--subheading-yes' : 'twer-popup--subheading-no';
			$popup_class[] = ! empty( $marker_meta_data->popup_description ) ? 'twer-popup--description-yes' : 'twer-popup--description-no';
			$popup_class[] = ! empty( $marker_meta_data->popup_button ) && ! empty( $marker_meta_data->popup_button['text'] ) ? 'twer-popup--button-yes' : 'twer-popup--button-no';

			$popup_class[] = 'twer-popup--openby-' . $marker_meta_data->popup_open_group['open_on'];
			if ( $open_default ) {
				$popup_class[] = 'twer-popup--open-default';
			}


			$popup_min_height     = isset( $marker_meta_data->popup_size['height'] ) ? $marker_meta_data->popup_size['height'] : '';
			$popup_min_width      = isset( $marker_meta_data->popup_size['width'] ) ? $marker_meta_data->popup_size['width'] : '';
			$popup_size           = '';
			$popup_size_alternate = '';

			if ( ! empty( $popup_min_height ) ) {
				$popup_size .= 'min-height:' . $popup_min_height . 'px;';
			}

			if ( ! empty( $popup_min_width ) ) {
				if ( ( empty( $popup_image ) && $marker_meta_data->popup_image_position === 'right' ) || $marker_meta_data->popup_image_position === 'top' ) {
					$popup_size_alternate .= $popup_min_width;
				} else {
					$popup_size .= 'min-width:' . $popup_min_width . 'px;';
				}
			}

			if ( ! empty( $popup_size ) ) {
				$popup_size = ' ' . $popup_size . ' ';
			}


			$popup_border_radius = isset( $marker_meta_data->popup_border_radius ) ? $marker_meta_data->popup_border_radius : '6';
			if ( ! is_numeric( $popup_border_radius ) && empty( $popup_border_radius ) ) {
				$popup_border_radius = '0';
			}


			$showCloseIcon  = isset( $marker_meta_data->popup_close_button['show'] ) ? twerGetNormalMetaCheckboxValue( $marker_meta_data->popup_close_button['show'] ) : 'no';
			$closeIconStyle = isset( $marker_meta_data->popup_close_button['style'] ) ? $marker_meta_data->popup_close_button['style'] : 'dark';


			$closeIconHTML = 'no';

			if ( 'yes' === $showCloseIcon && $openby !== 'always_open' ) {
				$closeIconHTML = 'yes';
			}


			/*  Style settings for popup heading */
			$popup_heading_size = isset( $marker_meta_data->popup_heading_size ) ? $marker_meta_data->popup_heading_size : '16';
			if ( ! is_numeric( $popup_heading_size ) && empty( $popup_heading_size ) ) {
				$popup_heading_size = '16';
			}

			$popup_heading_font_weight = isset( $marker_meta_data->popup_heading_font_weight ) ? $marker_meta_data->popup_heading_font_weight : '700';
			if ( ! is_numeric( $popup_heading_font_weight ) && empty( $popup_heading_font_weight ) ) {
				$popup_heading_font_weight = '400';
			}

			$style_heading = 'style="font-size:' . $popup_heading_size . 'px;font-weight:' . $popup_heading_font_weight . ';"';


			/*  Style settings for popup subheading */
			$popup_subheading_size = isset( $marker_meta_data->popup_subheading_size ) ? $marker_meta_data->popup_subheading_size : '13';
			if ( ! is_numeric( $popup_subheading_size ) && empty( $popup_subheading_size ) ) {
				$popup_subheading_size = '13';
			}

			$popup_subheading_font_weight = isset( $marker_meta_data->popup_subheading_font_weight ) ? $marker_meta_data->popup_subheading_font_weight : '600';
			if ( ! is_numeric( $popup_subheading_font_weight ) && empty( $popup_subheading_font_weight ) ) {
				$popup_subheading_font_weight = '400';
			}

			$style_subheading = 'style="font-size:' . $popup_subheading_size . 'px;font-weight:' . $popup_subheading_font_weight . ';"';


			/*  Style settings for popup description */
			$popup_description_size = isset( $marker_meta_data->popup_description_size ) ? $marker_meta_data->popup_description_size : '14';
			if ( ! is_numeric( $popup_description_size ) && empty( $popup_description_size ) ) {
				$popup_description_size = '13';
			}

			$popup_description_font_weight = isset( $marker_meta_data->popup_description_font_weight ) ? $marker_meta_data->popup_description_font_weight : '400';
			if ( ! is_numeric( $popup_description_font_weight ) && empty( $popup_description_font_weight ) ) {
				$popup_description_font_weight = '400';
			}

			$style_description = 'style="font-size:' . $popup_description_size . 'px;font-weight:' . $popup_description_font_weight . ';"';


			$popup_general_settings = [
				'classCss'      => implode( ' ', $popup_class ),
				'borderRadius'  => (int) $popup_border_radius,
				'sizeAlternate' => $popup_size_alternate,
				'size'          => $popup_size,
				'style'         => $marker_meta_data->popup_style,
				'openby'        => $openby,
				'position'      => [
					'value'     => $marker_meta_data->popup_position,
					'offset'    => $marker_meta_data->popup_offset,
					'placement' => $marker_meta_data->popup_position_options
				],
				'close'         => [
					'enable' => $closeIconHTML,
					'style'  => $closeIconStyle,
				],
				'gallery'       => [
					'placement' => $marker_meta_data->popup_image_position,
					'images'    => $popup_image
				],
				'customFields'  => $popupCustomFields,
			];


			if ( $openby === 'hover' || $openby === 'click' ) {
				$popup_general_settings['openDefault'] = $open_default;
			}


			if ( TWER_OLD_POPUP_FIELDS ) {
				$popup_general_settings['legacy'] = [
					'head'        => [
						'text'  => $popup_head,
						'style' => $style_heading
					],
					'subhead'     => [
						'text'  => $marker_meta_data->popup_subheading ?? '',
						'style' => $style_subheading,
					],
					'description' => [
						'text'  => $marker_meta_data->popup_description ?? '',
						'style' => $style_description,
					],
					'button'      => [
						'text'   => $marker_meta_data->popup_button['text'] ?? '',
						'target' => ! empty( $marker_meta_data->popup_button['target'] ) ? 'target="_blank"' : 'target="_parent"',
						'style'  => ! empty( $marker_meta_data->popup_button['color'] ) ? 'style="background-color:' . $marker_meta_data->popup_button['color'] . ';"' : '',
						'url'    => ! empty( $marker_meta_data->popup_button['url'] ) ? $marker_meta_data->popup_button['url'] : '#'
					]
				];
			}


			$popup_settings += $popup_general_settings;
		}


		$feature_result = $popup_settings;
	}

	return apply_filters( 'twer_get_marker_raw_feature', $feature_result, $marker_id );
}


function twer_get_features( int $map_id, array $markers, array $args = [] ): array {
	$category = $args['category'] ?? '';
	$cache    = $args['cache'] ?? false;

	$result_output = [
		'html'    => [
			'not_clusters' => [],
			'in_clusters'  => [],
		],
		'circles' => [
			'not_clusters'            => [],
			'in_clusters'             => [],
			'images'                  => [],
			'has_custom_images_sizes' => false
		]
	];


	$mapTourMarkers = twer_get_tour_markers( $map_id );

	if ( is_array( $markers ) && ! empty( $markers ) ) {
		foreach ( $markers as $marker_id ) {
			if ( ! empty( $category ) && ! has_term( $category, 'map-category', $marker_id ) ) {
				continue;
			}

			if ( $cache ) {
				$marker_feature_meta = get_post_meta( $marker_id, '_treweler_marker_feature', true );
				$feature             = ! empty( $marker_feature_meta ) ? $marker_feature_meta : twer_get_marker_raw_feature( $marker_id );
			} else {
				$feature = twer_get_marker_raw_feature( $marker_id );
			}

			$tourIndexNumber = '';
			if ( in_array( $marker_id, $mapTourMarkers, true ) ) {
				$tourIndexNumber = array_search( $marker_id, $mapTourMarkers, true );
			}

			$keyc = 'not_clusters';
			if ( $feature['properties']['allowMarkerCluster'] ) {
				$keyc = 'in_clusters';
			}
			$feature['properties']['tourIndexNumber'] = $tourIndexNumber;

			$marker_type = 'html';
			switch ( $feature['properties']['type'] ) {
				case 'circle' :
				case 'custom-performance' :
					$marker_type = 'circles';
					if ( isset( $feature['properties']['icon-size'] ) ) {
						$result_output[ $marker_type ]['has_custom_images_sizes'] = true;
					}
					if ( isset( $feature['properties']['icon-image'] ) ) {
						if ( ! isset( $result_output[ $marker_type ]['images'][ $feature['properties']['icon-image'] ] ) ) {
							$result_output[ $marker_type ]['images'][ $feature['properties']['icon-image'] ] = $feature['properties']['icon-image-url'];
							unset( $feature['properties']['icon-image-url'] );
						}
					}
					break;
			}

			$result_output[ $marker_type ][ $keyc ][] = apply_filters( 'twer_get_marker_raw_finish_feature', $feature, $marker_id );
		}
	}

	return $result_output;
}

function twer_get_markers( int $map_id, array $args = [] ) {
	$markers_ids = twer_get_markers_ids_for_map( $map_id );

	return apply_filters( 'twer_features', twer_get_features( $map_id, $markers_ids, $args ), $map_id, $args );
}


function twer_get_tour_markers( int $map_id ): array {
	$cluster_features = $route_features = $init_data = $circle_features = [];
	$mapTourMarkers   = [];


	$tourNumberStartFrom = explode( '/', get_post_meta( $map_id, '_treweler_tour_numbered_markers_start_from', true ) );

	$startFromNumber = reset( $tourNumberStartFrom );
	$startFromMarker = isset( $tourNumberStartFrom['1'] ) ? $tourNumberStartFrom['1'] : 1;

	$startFromNumber = empty( $startFromNumber ) && ! is_numeric( $startFromNumber ) ? 1 : (int) $startFromNumber;
	$startFromMarker = empty( $startFromMarker ) && ! is_numeric( $startFromMarker ) ? 1 : abs( (int) $startFromMarker );

	if ( 'yes' === twerGetNormalMetaCheckboxValue( get_post_meta( $map_id, '_treweler_tour_numbered_markers', true ) ) ) {

      $map  = get_post_meta( $map_id, '_treweler_map', true );
      $markers_list = isset($map['tour']['markers']) ? $map['tour']['markers'] : [];

      $data_map_raw = twer_get_meta( 'tour_marker_repeater', $map_id );
      $data_main    = isset( $data_map_raw['main'] ) ? $data_map_raw['main'] : [];
      $data_map = twer_isset( $data_map_raw ) ? $data_main : false;  //$data_map_raw['main'] ?: false arra ;

      if(!empty($markers_list) && $markers_list !== '{}') {
        $data_map = json_decode( $markers_list, true );
      }


		if ( ! empty( $data_map ) ) {
			foreach ( $data_map as $data_map_item ) {
				if ( -- $startFromMarker > 0 ) {
					continue;
				}

				$mapTourMarkers[ $startFromNumber ] = (int) $data_map_item['tour_marker_id'];
				$startFromNumber ++;

			}
		}
	}

	return $mapTourMarkers;
}


function twer_get_routes_features( int $map_id ) {


	$route_features = [];
	$api_key        = twer_get_api_key();
	$routes         = twer_get_routes_of_map( $map_id );
	// Fill route data
	if ( is_array( $routes ) && ! empty( $routes ) ) {
		foreach ( $routes as $route ) {

			$route_id           = isset( $route['id'] ) ? $route['id'] : 0;
			$route_line_dash    = isset( $route['routeLineDash'] ) && is_numeric( $route['routeLineDash'] ) ? (float) $route['routeLineDash'] : 1;
			$route_line_gap     = isset( $route['routeLineGap'] ) && is_numeric( $route['routeLineGap'] ) ? (float) $route['routeLineGap'] : 1;
			$dynamic_route_data = [
				'line-dasharray' => [
					$route_line_dash,
					$route_line_gap
				]
			];

			if ( $route['routeProfile'] != 'no' && trim( $route['routeGPX'] ) == '' && ! empty( $route['routeCoords'] && ! empty( $route['routeProfile'] ) ) ) {


				$url_route = 'https://api.mapbox.com/directions/v5/mapbox/' . $route['routeProfile'] . '/' . $route['routeCoords'] . '?geometries=geojson&overview=full&access_token=pk.eyJ1IjoiYWw1ZHkiLCJhIjoiY2w4YTJhaXk4MDBueTNvbzdkZ2cxbDJjbCJ9.-igHnoIAUa8spUuQG4P5eQ';


				$response = wp_remote_get( $url_route, [
					'sslverify' => false,
				] );

				$body      = wp_remote_retrieve_body( $response );
				$body_json = json_decode( $body );

				$remote_routes      = isset( $body_json->routes ) ? $body_json->routes : [];
				$remote_coordinates = [];
				foreach ( $remote_routes as $local_route ) {
					$remote_coordinates = isset( $local_route->geometry->coordinates ) ? $local_route->geometry->coordinates : [];
				}

                $route_props = [
	                'route_id'       => esc_js( $route['id'] ),
	                'line-color'     => esc_js( $route['routeColor'] ),
	                'line-width'     => esc_js( $route['routeLineWidth'] ),
	                'line-opacity'   => esc_js( $route['routeLineOpacity'] ),
	                'line-dasharray' => [ (int) $route['routeLineDash'], (int) $route['routeLineGap'] ],
	                'category'       => wp_get_post_terms( $route['id'], 'map-category', array( 'fields' => 'ids' ) ),
                  'border-color'   => $route['border-color'],
                    'border-width'   => $route['border-width'],
                  'url' => $url_route,
                ];
				$route_hover_props = twer_get_route_hover_props($route['id']);

				$route_features[] = [
					'type'       => 'Feature',
					'geometry'   => [
						'type'        => 'LineString',
						'coordinates' => $remote_coordinates
					],
					'properties' => $route_props + $route_hover_props
				];
			} else {

				if ( trim( $route['routeGPX'] ) == '' ) {

					$fs_coords  = [];
					$coords_str = explode( ";", $route['routeCoords'] );
					foreach ( $coords_str as $lls ) {
						$ll  = explode( ",", $lls );
						$llA = [];
						foreach ( $ll as $l ) {
							if ( $l ) {
								$llA[] = floatval( $l );
							}
						}
						if ( $llA ) {
							$fs_coords[] = $llA;
						}
					}

					if ( $fs_coords ) {
						$route_props = [
							'route_id'       => esc_js( $route['id'] ),
							'line-color'     => esc_js( $route['routeColor'] ),
							'line-width'     => esc_js( $route['routeLineWidth'] ),
							'line-opacity'   => esc_js( $route['routeLineOpacity'] ),
							'line-dasharray' => [
								(int) $route['routeLineDash'],
								(int) $route['routeLineGap']
							],
							'ld1'            => 1,
							'ld2'            => 2,
							'category'       => wp_get_post_terms( $route['id'], 'map-category', array( 'fields' => 'ids' ) ),
                            'border-color'   => $route['border-color'],
                            'border-width'   => $route['border-width'],
                          'url' => '',
						];
						$route_hover_props = twer_get_route_hover_props($route['id']);

						$route_features[] = [
							'type'       => 'Feature',
							'geometry'   => [
								'type'        => 'LineString',
								'coordinates' => $fs_coords
							],
							'properties' => $route_props + $route_hover_props
						];

					}

				} else {


					$response = wp_remote_get( $route['routeGPX'], [
						'sslverify' => false,
					] );

					$body = wp_remote_retrieve_body( $response );

                    $__prev_libxml_use_internal_errors = libxml_use_internal_errors( true );
                    $__prev_entity_loader_state = null;
                    if ( PHP_VERSION_ID < 80000 && function_exists( 'libxml_disable_entity_loader' ) ) {
                        // Only call on PHP < 8 to avoid deprecation warnings
                        $__prev_entity_loader_state = libxml_disable_entity_loader( true );
                    }

                    $xml = simplexml_load_string( $body, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET );

                    // Restore libxml settings
                    if ( PHP_VERSION_ID < 80000 && function_exists( 'libxml_disable_entity_loader' ) && $__prev_entity_loader_state !== null ) {
                        libxml_disable_entity_loader( $__prev_entity_loader_state );
                    }
                    libxml_clear_errors();
                    libxml_use_internal_errors( $__prev_libxml_use_internal_errors );

                    $gpx_coordinates = [];
					if ( $xml !== false ) {

						foreach ( $xml->trk as $trk ) {
							foreach ( $trk->trkseg as $trkseg ) {
								foreach ( $trkseg->trkpt as $trkpt ) {
									$lat               = (float) $trkpt['lat'];
									$lon               = (float) $trkpt['lon'];
									$gpx_coordinates[] = [ $lon, $lat ];
								}
							}
						}
					}



					$route_props = [
						'route_id'       => esc_js( $route['id'] ),
						'line-color'     => esc_js( $route['routeColor'] ),
						'line-width'     => esc_js( $route['routeLineWidth'] ),
						'line-opacity'   => esc_js( $route['routeLineOpacity'] ),
						'category'       => wp_get_post_terms( $route['id'], 'map-category', array( 'fields' => 'ids' ) ),
						'line-dasharray' => [ (int) $route['routeLineDash'], (int) $route['routeLineGap'] ],
                        'border-color'   => $route['border-color'],
                        'border-width'   => $route['border-width'],
                      'url' =>  $route['routeGPX']
					];
                    $route_hover_props = twer_get_route_hover_props($route['id']);


					$route_features[] = [
						'type'       => 'Feature',
						'geometry'   => [
							'type'        => 'LineString',
							'coordinates' => $gpx_coordinates
						],
						'properties' => $route_props + $route_hover_props
					];
				}
			}
		}
	}


	return apply_filters( 'twer_routes_data_output', $route_features, $map_id );
}

function twer_get_route_hover_props( $route_id ): array {
  $route_meta = get_post_meta( $route_id, '_treweler_route', true );
  $enable_route_hover = isset( $route_meta['hover_enable'] ) ? twerGetNormalMetaCheckboxValue( $route_meta['hover_enable'] ) : 'no';
  $related_marker_id = isset( $route_meta['marker'] ) ? (int) $route_meta['marker'] : 0;
  $enable_click_fit_bounds = isset( $route_meta['enable_click_fit_bounds'] ) ? twerGetNormalMetaCheckboxValue( $route_meta['enable_click_fit_bounds'] ) : 'no';
    $enable_tour_trigger = isset( $route_meta['enable_tour_trigger'] ) ? twerGetNormalMetaCheckboxValue( $route_meta['enable_tour_trigger'] ) : 'no';
  $enable_gpx_download = isset( $route_meta['enable_gpx_download'] ) ? twerGetNormalMetaCheckboxValue( $route_meta['enable_gpx_download'] ) : 'no';


  $gpx_download = [
          'enable' => $enable_gpx_download
  ];
  if($enable_gpx_download === 'yes') {
    $gpx_download['control_position'] = $route_meta['gpx_download_btn_position'] ?? 'top_left';
  }

  $route_hover_props = [
    'shape_id' => (int) $route_id,
    'related_marker_id'          => $related_marker_id,
    'enable_hover'            => $enable_route_hover,
    'enable_fit_bounds' => $enable_click_fit_bounds,
    'gpx_download' => $gpx_download,
    'enable_tour_trigger' => $enable_tour_trigger
  ];

  if ( $enable_route_hover === 'yes' ) {
    $route_hover_color = $route_meta['hover_color'] ?? '#438ee4';
    $hover_line_width = isset( $route_meta['hover_line_width'] ) && is_numeric( $route_meta['hover_line_width'] ) && $route_meta['hover_line_width'] !== '' ? (int) $route_meta['hover_line_width'] : 3;
    $hover_line_opacity = isset( $route_meta['hover_line_opacity'] ) && is_numeric( $route_meta['hover_line_opacity'] ) && $route_meta['hover_line_opacity'] !== '' ? (float) $route_meta['hover_line_opacity'] : 1;



    $hover_border_color = $route_meta['hover_border_color'] ?? '#ffffff';
    $hover_border_width = isset( $route_meta['hover_border_width'] ) && is_numeric( $route_meta['hover_border_width'] ) && $route_meta['hover_border_width'] !== '' ? (int) $route_meta['hover_border_width'] : 0;

    $route_hover_props = $route_hover_props + [
        'hover-line-color'   => $route_hover_color,
        'hover-line-width'   => $hover_line_width,
        'hover-line-opacity' => $hover_line_opacity,
        'hover-border-color' => $hover_border_color,
        'hover-border-width' => $hover_border_width
      ];
  }

  return $route_hover_props;

}
