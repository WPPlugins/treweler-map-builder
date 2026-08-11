<?php
/**
 * List tables.
 *
 * @package  Treweler/Admin
 * @version  0.24
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( class_exists( 'TWER_Admin_List_Table', false ) ) {
    return;
}

/**
 * TWER_Admin_List_Table Class.
 */
abstract class TWER_Admin_List_Table {

    /**
     * Post type.
     *
     * @var string
     */
    protected $list_table_type = '';

    /**
     * Object being shown on the row.
     *
     * @var object|null
     */
    protected $object = null;

    /**
     * Registry of rules for post_type
     *
     * @var array
     */
    protected static array $ui_cleanup_registry = [];

    /**
     * A flag to prevent the JS code from being displayed repeatedly.
     *
     * @var bool
     */
    protected static bool $ui_script_printed = false;

    /**
     * Constructor.
     */
    public function __construct() {
        if ( ! $this->list_table_type ) {
            return;
        }
        add_filter( 'view_mode_post_types', [ $this, 'disable_view_mode' ] );
        add_action( 'restrict_manage_posts', [ $this, 'restrict_manage_posts' ] );
        add_filter( 'default_hidden_columns', [ $this, 'default_hidden_columns' ], 10, 2 );
        add_filter( 'bulk_actions-edit-' . $this->list_table_type, [ $this, 'define_bulk_actions' ] );
        add_filter( 'handle_bulk_actions-edit-' . $this->list_table_type, [ $this, 'handle_bulk_actions' ], 10, 3 );
        add_filter( 'manage_edit-' . $this->list_table_type . '_sortable_columns', [ $this, 'define_sortable_columns' ] );
        add_filter( 'post_row_actions', [ $this, 'row_actions' ], 100, 2 );
        add_filter( 'list_table_primary_column', [ $this, 'list_table_primary_column' ], 10, 2 );
        add_filter( 'manage_' . $this->list_table_type . '_posts_columns', [ $this, 'define_columns' ] );
        add_action( 'manage_' . $this->list_table_type . '_posts_custom_column', [ $this, 'render_columns' ], 10, 2 );
        add_filter( 'request', array( $this, 'request_query' ) );


        $raw = (array) $this->get_ui_cleanup_spec();
        $raw = apply_filters('twer_admin_ui_cleanup_child_spec', $raw, $this->list_table_type, $this);

        if ( ! empty( $raw ) ) {
            self::$ui_cleanup_registry[ $this->list_table_type ] = self::normalize_spec($raw, $this->list_table_type);
        }

        add_action( 'admin_print_footer_scripts-edit.php', [ __CLASS__, 'print_cleanup_script_once' ], 9 );
    }


    /**
     * Descendants override and return the declarative specification:
     *
     * @return array
     */
    protected function get_ui_cleanup_spec(): array {
        return [];
    }

    /**
     * We are normalizing the structure (secure keys).
     *
     * @param array $spec
     * @param string $post_type
     *
     * @return array
     *
     */
    protected static function normalize_spec(array $spec, string $post_type = ''): array {
        // ← Before: $allowed = ['title','slug','date','password','categories','order','status'];
        $allowed = apply_filters( 'twer_admin_ui_cleanup_allowed_keys', ['title','slug','date','password','categories','order','status'], $post_type );

        $out = [];
        foreach ($spec as $k => $v) {
            if (is_int($k)) { $key = (string) $v; $val = false; }
            else           { $key = (string) $k; $val = (bool) $v; }

            if (in_array($key, $allowed, true)) {
                $out[$key] = $val;
            }
        }

        /**
         * Allows you to modify the normalized specification FOR A SPECIFIC type.
         * @param array  $out       Normalized sintering
         * @param array  $spec      The original sintering of the descendant.
         * @param string $post_type Current CPT class
         */
        return apply_filters('twer_admin_ui_cleanup_normalized_spec', $out, $spec, $post_type);
    }

    /**
     * We print a single inline script with the registry, only on the screens where it is needed.
     * It is called only once from any descendant thanks to the static method.
     *
     * @return void
     */
    public static function print_cleanup_script_once(): void {
        if ( self::$ui_script_printed ) return;
        $screen = get_current_screen();
        if ( ! $screen || $screen->base !== 'edit' ) return;

        $enabled = apply_filters('twer_admin_ui_cleanup_enable', true, $screen);
        if (!$enabled) return;

        $registry = array_intersect_key(
                self::$ui_cleanup_registry,
                array_flip( array_keys( get_post_types([], 'names') ) )
        );
        if ( empty($registry) ) return;

        $registry = apply_filters('twer_admin_edit_ui_cleanup_registry', $registry, $screen);

        self::$ui_script_printed = true;

        do_action('twer_admin_ui_cleanup_before_print', $registry, $screen);

        $registry = apply_filters('twer_admin_edit_ui_cleanup_registry', $registry, $screen);
        $json = wp_json_encode($registry, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
        if ( ! $json ) return;
        ?>
        <script>
          (function(){
            var REGISTRY = <?php echo $json; ?>;

            var CURRENT_PT = <?php echo wp_json_encode( $screen->post_type ); ?> || '';

            var spec = (CURRENT_PT && REGISTRY[CURRENT_PT]) ? REGISTRY[CURRENT_PT] : {};


            function asElem(ctx){ return (ctx && typeof ctx.querySelectorAll === 'function') ? ctx : document; }
            function $$(selector, ctx){ return Array.from(asElem(ctx).querySelectorAll(selector)); }
            function rmEl(el){ if (el && el.parentNode) el.parentNode.removeChild(el); }
            function rmClosest(el, sel){ if (!el) return; var box = el.closest(sel); rmEl(box || el); }



            function removeTitle(ctx){ $$('input[name="post_title"]', ctx).forEach(function(input){ rmClosest(input, 'label'); }); }

            function removeSlug(ctx){ $$('input[name="post_name"]', ctx).forEach(function(input){ rmClosest(input, 'label'); }); }

            function removeDate(ctx){ $$('.inline-edit-date', ctx).forEach(rmEl); }

            function removePassword(ctx){ $$('input[name="post_password"]', ctx).forEach(function(input){ rmClosest(input, '.inline-edit-group'); }); }

            function removeCategories(ctx){ $$('.cat-checklist', ctx).forEach(function(ul){ rmClosest(ul, '.inline-edit-categories'); }); }

            function removeOrder(ctx){ $$('input[name="menu_order"]', ctx).forEach(function(input){ rmClosest(input, 'label'); }); }

            function removeStatus(ctx){ $$('select[name="_status"]', ctx).forEach(function(sel){ rmClosest(sel, 'label'); rmClosest(sel, '.inline-edit-group'); }); }


            function applySpec(ctx){
              if (spec.hasOwnProperty('title')      && spec.title      === false) removeTitle(ctx);
              if (spec.hasOwnProperty('slug')       && spec.slug       === false) removeSlug(ctx);
              if (spec.hasOwnProperty('date')       && spec.date       === false) removeDate(ctx);
              if (spec.hasOwnProperty('password')   && spec.password   === false) removePassword(ctx);
              if (spec.hasOwnProperty('categories') && spec.categories === false) removeCategories(ctx);
              if (spec.hasOwnProperty('order')      && spec.order      === false) removeOrder(ctx);
              if (spec.hasOwnProperty('status')     && spec.status     === false) removeStatus(ctx);
            }


            document.querySelectorAll('.inline-edit-row, .bulk-edit-row, .inline-editor').forEach(applySpec);


            var mo = new MutationObserver(function(muts){
              muts.forEach(function(m){
                m.addedNodes.forEach(function(node){
                  if (!(node instanceof HTMLElement)) return;
                  if (node.matches('.inline-edit-row, .bulk-edit-row, .inline-editor')) {
                    applySpec(node);
                  } else if (typeof node.querySelectorAll === 'function') {
                    node.querySelectorAll('.inline-edit-row, .bulk-edit-row, .inline-editor').forEach(applySpec);
                  }
                });
              });
            });
            mo.observe(document.body, { childList:true, subtree:true });
          })();
        </script>
        <?php

        do_action('twer_admin_ui_cleanup_after_print', $registry, $screen);
    }


    /**
     * Handle any filters.
     *
     * @param array $query_vars Query vars.
     *
     * @return array
     */
    public function request_query( array $query_vars ): array {
        global $typenow;

        if ( $this->list_table_type === $typenow ) {
            return $this->query_filters( $query_vars );
        }

        return $query_vars;
    }

    /**
     * Handle any custom filters.
     *
     * @param array $query_vars Query vars.
     *
     * @return array
     */
    protected function query_filters( $query_vars ) {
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
        return $columns;
    }

    /**
     * Define bulk actions.
     *
     * @param array $actions Existing actions.
     *
     * @return array
     */
    public function define_bulk_actions( $actions ) {
        return $actions;
    }

    /**
     * Render individual columns.
     *
     * @param string $column Column ID to render.
     * @param int $post_id Post ID being shown.
     */
    public function render_columns( $column, $post_id ) {
        $this->prepare_row_data( $post_id );

        if ( ! $this->object ) {
            return;
        }

        if ( is_callable( [ $this, 'render_' . $column . '_column' ] ) ) {
            $this->{"render_{$column}_column"}();
        }
    }

    /**
     * Pre-fetch any data for the row each column has access to it.
     *
     * @param int $post_id Post ID being shown.
     */
    protected function prepare_row_data( $post_id ) {
    }

    /**
     * Removes this type from list of post types that support "View Mode" switching.
     * View mode is seen on posts where you can switch between list or excerpt. Our post types don't support
     * it, so we want to hide the useless UI from the screen options tab.
     *
     * @param array $post_types Array of post types supporting view mode.
     *
     * @return array Array of post types supporting view mode, without this type.
     */
    public function disable_view_mode( $post_types ) {
        unset( $post_types[ $this->list_table_type ] );

        return $post_types;
    }

    /**
     * See if we should render search filters or not.
     */
    public function restrict_manage_posts() {
        global $typenow;

        if ( $this->list_table_type === $typenow ) {
            $this->render_filters();
        }
    }

    /**
     * Render any custom filters and search inputs for the list table.
     */
    protected function render_filters() {
    }


    /**
     * Set row actions.
     *
     * @param array $actions Array of actions.
     * @param WP_Post $post Current post object.
     *
     * @return array
     */
    public function row_actions( $actions, $post ) {
        if ( $this->list_table_type === $post->post_type ) {
            return $this->get_row_actions( $actions, $post );
        }

        return $actions;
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
        return $actions;
    }

    /**
     * Adjust which columns are displayed by default.
     *
     * @param array $hidden Current hidden columns.
     * @param object $screen Current screen.
     *
     * @return array
     */
    public function default_hidden_columns( $hidden, $screen ) {
        if ( isset( $screen->id ) && 'edit-' . $this->list_table_type === $screen->id ) {
            $hidden = array_merge( $hidden, $this->define_hidden_columns() );
        }

        return $hidden;
    }

    /**
     * Define hidden columns.
     *
     * @return array
     */
    protected function define_hidden_columns() {
        return [];
    }

    /**
     * Set list table primary column.
     *
     * @param string $default Default value.
     * @param string $screen_id Current screen ID.
     *
     * @return string
     */
    public function list_table_primary_column( $default, $screen_id ) {
        if ( 'edit-' . $this->list_table_type === $screen_id && $this->get_primary_column() ) {
            return $this->get_primary_column();
        }

        return $default;
    }

    /**
     * Define primary column.
     *
     * @return string
     */
    protected function get_primary_column() {
        return '';
    }

    /**
     * Define which columns are sortable.
     *
     * @param array $columns Existing columns.
     *
     * @return array
     */
    public function define_sortable_columns( $columns ) {
        return $columns;
    }


    /**
     * Handle bulk actions.
     *
     * @param string $redirect_to URL to redirect to.
     * @param string $action Action name.
     * @param array $ids List of ids.
     *
     * @return string
     */
    public function handle_bulk_actions( $redirect_to, $action, $ids ) {
        return esc_url_raw( $redirect_to );
    }
}
