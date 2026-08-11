<?php

function get_marker_badge_settings(): array {
	global $post;
	$post_id = $post->ID ?? 0;

	$marker        = get_post_meta( $post_id, '_treweler_marker', true );
	$custom_fields = wp_list_pluck( get_posts( [
		'post_type'      => 'twer-custom-fields',
		'post_status'    => 'publish',
		'posts_per_page' => - 1,
		'meta_query'     => [
			[
				'key'     => '_treweler_custom_field_type',
				'value'   => 'number',
				'compare' => '='
			],
		]
	] ), 'post_title', 'ID' );
	$badge_id = $marker['badge_id'] ?? '';
	$badge_weight = $marker['badge_weight'] ?? '400';

	$options = [
		[
			'label'    => __( 'Select Field', 'treweler' ),
			'selected' => empty($badge_id),
			'value'    => ''
		],
	];
	if ( ! empty( $custom_fields ) ) {

		foreach ( $custom_fields as $id => $label ) {

			$options[] = [
				'label'    => $label,
				'selected' => (int) $badge_id === $id ,
				'value'    => $id
			];
		}
	}

	return [
		[
			'type' => 'textarea',
			'tr_class' => 'd-none',
			'name' => 'badge_all_custom_fields',
			'id' => 'js-twer-badge-all-custom-fields',
			'label' => esc_html__( 'Custom Fields', 'treweler' ),
			'value'     => esc_attr( wp_json_encode( $custom_fields ) ),
			'atts' => ['disabled']
		],


		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Show Badge', 'treweler' ),
			'value' => [
				[
					'type'  => 'checkbox',
					'name'  => 'badge_enable',
					'group_class'        => 'col-simple',
					'value' => [
						[
							'label'   => '',
							'checked' =>  in_array( 'yes', isset( $marker['badge_enable'] ) ? (array)  $marker['badge_enable'] : [] ),
							'value'   => 'yes'
						]
					]
				],
			]
		],

		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Custom Field', 'treweler' ),
			'value' => [
				[
					'type'  => 'select',
					'name'  => 'badge_id',
					'id' => 'js-twer-badge-id',
					'group_class' => 'col-fixed col-fixed-565',
					'value' => $options
				],
			]
		],
				[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Visibility', 'treweler' ),
			'value' => [
				[
					'type'  => 'checkbox',
					'name'  => 'badge_popup',
					'group_class' => 'col-fixed col-fixed--100',
					'label' => esc_html__( 'Marker Popup', 'treweler' ),
					'value' => [
						[
							'label'   => '',
							'checked' =>  in_array( 'yes', isset( $marker['badge_popup'] ) ? (array)  $marker['badge_popup'] : [] ),
							'value'   => 'yes'
						]
					]
				],
				[
					'type'  => 'checkbox',
					'name'  => 'badge_locator_preview',
					'group_class' => 'col-fixed col-fixed--100',
					'label' => esc_html__( 'Locator List', 'treweler' ),
					'value' => [
						[
							'label'   => '',
							'checked' =>  in_array( 'yes', isset( $marker['badge_locator_preview'] ) ? (array)  $marker['badge_locator_preview'] : [] ),
							'value'   => 'yes'
						]
					]
				],
				[
					'type'  => 'checkbox',
					'name'  => 'badge_locator',
					'group_class' => 'col-fixed col-fixed--100',
					'label' => esc_html__( 'Locator Details', 'treweler' ),
					'value' => [
						[
							'label'   => '',
							'checked' =>  in_array( 'yes', isset( $marker['badge_locator'] ) ? (array)  $marker['badge_locator'] : [] ),
							'value'   => 'yes'
						]
					]
				],
			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Text Style', 'treweler' ),
			'value' => [
				[
					'type'        => 'text',
					'postfix'     => 'px',
					'size'        => 'small',
					'name'        => 'badge_size',
					'group_class' => 'col-fixed col-fixed--220',
					'value'       => $marker['badge_size'] ?? '',
					'placeholder' => '14'
				],
				[
					'type'  => 'select',
					'name'  => 'badge_weight',
					'value' => [
						[
							'label'    => esc_html__( 'Thin 100', 'treweler' ),
							'selected' => $badge_weight === '100',
							'value'    => '100'
						],
						[
							'label'    => esc_html__( 'Extra Light 200', 'treweler' ),
							'selected' => $badge_weight === '200',
							'value'    => '200'
						],
						[
							'label'    => esc_html__( 'Light 300', 'treweler' ),
							'selected' => $badge_weight === '300',
							'value'    => '300'
						],
						[
							'label'    => esc_html__( 'Regular 400', 'treweler' ),
							'selected' => $badge_weight === '400',
							'value'    => '400'
						],
						[
							'label'    => esc_html__( 'Medium 500', 'treweler' ),
							'selected' => $badge_weight === '500',
							'value'    => '500'
						],
						[
							'label'    => esc_html__( 'Semi Bold 600', 'treweler' ),
							'selected' => $badge_weight === '600',
							'value'    => '600'
						],
						[
							'label'    => esc_html__( 'Bold 700', 'treweler' ),
							'selected' => $badge_weight === '700',
							'value'    => '700'
						],
						[
							'label'    => esc_html__( 'Extra Bold 800', 'treweler' ),
							'selected' => $badge_weight === '800',
							'value'    => '800'
						],
						[
							'label'    => esc_html__( 'Black 900', 'treweler' ),
							'selected' => $badge_weight === '900',
							'value'    => '900'
						],
					]
				],
			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Font Color', 'treweler' ),
			'value' => [
				[
					'type'  => 'colorpicker',
					'name'  => 'badge_color_positive',
					'group_class' => 'col-fixed col-fixed--130',
					'label' => esc_html__( 'Positive Value', 'treweler' ),
					'value' => $marker['badge_color_positive'] ?? '#135315'
				],
				[
					'type'  => 'colorpicker',
					'name'  => 'badge_color_negative',
					'group_class' => 'col-fixed col-fixed--130',
					'label' => esc_html__( 'Negative Value', 'treweler' ),
					'value' => $marker['badge_color_negative'] ?? '#6F2020'
				],
			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Background Color', 'treweler' ),
			'value' => [
				[
					'type'  => 'colorpicker',
					'name'  => 'badge_bg_color_positive',
					'group_class' => 'col-fixed col-fixed--130',
					'label' => esc_html__( 'Positive Value', 'treweler' ),
					'value' => $marker['badge_bg_color_positive'] ?? '#DAF2DA'
				],
				[
					'type'  => 'colorpicker',
					'name'  => 'badge_bg_color_negative',
					'group_class' => 'col-fixed col-fixed--130',
					'label' => esc_html__( 'Negative Value', 'treweler' ),
					'value' => $marker['badge_bg_color_negative'] ?? '#FCE3E3'
				],
			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Corner Radius', 'treweler' ),
			'value' => [
				[
					'type'        => 'text',
					'postfix'     => 'px',
					'size'        => 'small',
					'name'        => 'badge_corner_radius_size',
					'group_class' => 'col-fixed col-fixed--130',
					'value'       => $marker['badge_corner_radius_size'] ?? '',
					'placeholder' => '3'
				]
			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Paddings', 'treweler' ),
			'value' => [

				[
					'type'        => 'text',
					'name'        => 'badge_padding_top',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '6',
					'label'       => esc_html__( 'Top', 'treweler' ),
					'value'       => $marker['badge_padding_top'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_padding_bottom',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '6',
					'label'       => esc_html__( 'Bottom', 'treweler' ),
					'value'       => $marker['badge_padding_bottom'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_padding_left',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '10',
					'label'       => esc_html__( 'Left', 'treweler' ),
					'value'       => $marker['badge_padding_left'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_padding_right',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '10',
					'label'       => esc_html__( 'Right', 'treweler' ),
					'value'       => $marker['badge_padding_right'] ?? ''
				],

			]
		],
		[
			'type'  => 'group',
			'name'  => '_treweler_marker',
			'label' => esc_html__( 'Margins', 'treweler' ),
			'value' => [

				[
					'type'        => 'text',
					'name'        => 'badge_margin_top',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '0',
					'label'       => esc_html__( 'Top', 'treweler' ),
					'value'       => $marker['badge_margin_top'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_margin_bottom',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '0',
					'label'       => esc_html__( 'Bottom', 'treweler' ),
					'value'       => $marker['badge_margin_bottom'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_margin_left',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '0',
					'label'       => esc_html__( 'Left', 'treweler' ),
					'value'       => $marker['badge_margin_left'] ?? ''
				],
				[
					'type'        => 'text',
					'name'        => 'badge_margin_right',
					'postfix'     => 'px',
					'group_class'        => 'col-fixed col-fixed--130',
					'placeholder' => '0',
					'label'       => esc_html__( 'Right', 'treweler' ),
					'value'       => $marker['badge_margin_right'] ?? ''
				],

			]
		],



	];
}


