<?php
/**
 * List tables: marker.
 *
 * @package  Treweler/Admin
 * @version  0.24
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( class_exists( 'TWER_Admin_List_Table_Marker', false ) ) {
  return;
}

if ( ! class_exists( 'TWER_Admin_List_Table', false ) ) {
  include_once 'abstract-class-twer-admin-list-table.php';
}

/**
 * TWER_Admin_List_Table_Products Class.
 */
class TWER_Admin_List_Table_Marker extends TWER_Admin_List_Table {

  /**
   * Post type.
   *
   * @var string
   */
  protected $list_table_type = 'marker';

  /**
   * Constructor.
   */
  public function __construct() {
    parent::__construct();
  }

  /**
   * Define which columns are sortable.
   *
   * @param array $columns Existing columns.
   *
   * @return array
   */
  public function define_sortable_columns( $columns ) {
    $custom = [
      'map_name' => 'map_name',
      'name'     => 'title',
      'map_order'     => 'map_order',
    ];

    return wp_parse_args( $custom, $columns );
  }

  protected function get_ui_cleanup_spec(): array {
    return ['password', 'status' ];
  }


  /**
   * Handle any filters.
   *
   * @param array $query_vars
   *
   * @return array
   */
  public function request_query( array $query_vars ) : array {
    global $typenow;

    if ( $typenow === 'marker' ) {
      return $this->query_filters( $query_vars );
    }

    return $query_vars;
  }



  /**
   * Handle any custom filters.
   *
   * @param array $query_vars Query vars.
   * @return array
   */
  protected function query_filters( $query_vars ) {

    // Sorting.
    if ( isset( $query_vars['orderby'] ) ) {
      if ( 'map_order' === $query_vars['orderby'] ) {
        // @codingStandardsIgnoreStart
        $query_vars = array_merge( $query_vars, array(
          'orderby'   => 'menu_order',
        ) );
        // @codingStandardsIgnoreEnd
      }
    }
    return $query_vars;
  }


  /**
   * Define which columns to show on this screen.
   *
   * @param array $columns Existing columns.
   *
   * @return array
   */
  public function define_columns( $columns ) {
    if ( empty( $columns ) && ! is_array( $columns ) ) {
      $columns = [];
    }

    unset( $columns['title'], $columns['comments'], $columns['date'], $columns['categories'] );

    $show_columns = [];
    $show_columns['cb'] = '<input type="checkbox" />';
    $show_columns['name'] = esc_html__( 'Name', 'treweler' );
    if(!TWER_IS_FREE) {
      $show_columns['taxonomy-map-category'] = esc_html__( 'Categories', 'treweler' );
    }
    $show_columns['map_name'] = esc_html__( 'Marker Map', 'treweler' );
    $show_columns['map_order'] = esc_html__( 'Order', 'treweler' );
    $show_columns['date'] = esc_html__( 'Date', 'treweler' );

    return array_merge( $show_columns, $columns );
  }

  /**
   * Define primary column.
   *
   * @return string
   */
  protected function get_primary_column() {
    return 'name';
  }

  /**
   * Get row actions to show in the list table.
   *
   * @param array $actions Array of actions.
   * @param WP_Post $post Current post object.
   *
   * @return array
   */
  protected function get_row_actions( $actions, $post ) {
    unset( $actions['view'] );
    /* translators: %d: post ID. */
    return array_merge( [ 'id' => sprintf( esc_html__( 'ID: %d', 'treweler' ), $post->ID ) ], $actions );
  }

  /**
   * Render column: name.
   */
  protected function render_name_column() {
    global $post;

    $edit_link = get_edit_post_link( $this->object->post_id );
    $title = _draft_or_post_title();

    echo '<strong><a class="row-title" href="' . esc_url( $edit_link ) . '">' . esc_html( $title ) . '</a>';

    _post_states( $post );

    echo '</strong>';

    $parent_id = wp_get_post_parent_id( $this->object->post_id );
    if ( $parent_id > 0 ) {
      echo '&nbsp;&nbsp;&larr; <a href="' . esc_url( get_edit_post_link( $parent_id ) ) . '">' . get_the_title( $parent_id ) . '</a>'; // @codingStandardsIgnoreLine.
    }

    get_inline_data( $post );
  }


  /**
   * Render columm: map_name.
   */
  protected function render_map_name_column() {
    $post_id = isset( $this->object->ID ) ? $this->object->ID : '';
    $marker_map_id = get_post_meta( $post_id, '_treweler_marker_map_id', true );

    if ( is_array( $marker_map_id ) ) {
      $edit_links = [];
      foreach ( $marker_map_id as $id ) {
        if ( 'publish' !== get_post_status( $id ) && 'pending' !== get_post_status( $id ) ) {
          continue;
        }

        $edit_links[] = '<a href="' . esc_url( get_edit_post_link( $id ) ) . '" title="' . get_the_title( $id ) . '">' . get_the_title( $id ) . '</a>';
      }
      echo implode( ', ', $edit_links );
    } else {
      if ( $marker_map_id !== '' &&  ( 'publish' === get_post_status( $marker_map_id ) ||  'pending' === get_post_status( $marker_map_id ) ) ) {
        echo '<a href="' . esc_url( get_edit_post_link( $marker_map_id ) ) . '" title="' . get_the_title( $marker_map_id ) . '">' . get_the_title( $marker_map_id ) . '</a>';
      }
    }
  }


  /**
   * Render columm: map_order.
   */
  protected function render_map_order_column() {
    $post_id = $this->object->ID ?? 0;
    echo $post_id ? (int) get_post_field( 'menu_order', $post_id) : 0;
  }


  /**
   * Pre-fetch any data for the row each column has access to it. the_marker global is there for bw compat.
   *
   * @param int $post_id Post ID being shown.
   */
  protected function prepare_row_data( $post_id ) {
    global $the_marker;

    if ( empty( $this->object ) || $this->object->post_id !== $post_id ) {
      $the_marker = get_post( $post_id );
      $this->object = $the_marker;
    }
  }

}
