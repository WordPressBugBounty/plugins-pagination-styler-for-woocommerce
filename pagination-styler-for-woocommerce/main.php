<?php
define( "BeRocket_pagination_domain", 'pagination-styler-for-woocommerce'); 
define( "pagination_TEMPLATE_PATH", plugin_dir_path( __FILE__ ) . "templates/" );
load_plugin_textdomain('pagination-styler-for-woocommerce', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/');
require_once(plugin_dir_path( __FILE__ ).'berocket/framework.php');
foreach (glob(__DIR__ . "/includes/*.php") as $filename)
{
    include_once($filename);
}
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
include_once(plugin_dir_path( __FILE__ ) . "includes/admin/funnels.php");

class BeRocket_Pagination extends BeRocket_Framework {
    public static $settings_name = 'br-pagination-options';
    protected $plugin_version_capability = 0;
    protected static $instance;
    public $block_pagination_loop = false;
    protected $block_pagination_loop_stack = array();
    public $import_export = array(
        'javascript_settings' => array(
            'page_load' => array(
                'export_type' => 'remove'
            )
        )
    );
    protected $disable_settings_for_admin = array(
        array('javascript_settings', 'page_load'),
    );
    protected $check_init_array = array(
        array(
            'check' => 'woocommerce_version',
            'data' => array(
                'version' => '3.0',
                'operator' => '>=',
                'notice'   => 'Plugin Pagination Styler for WooCommerce required WooCommerce version 3.0 or higher'
            )
        ),
        array(
            'check' => 'framework_version',
            'data' => array(
                'version' => '2.1',
                'operator' => '>=',
                'notice'   => 'Please update all BeRocket plugins to the most recent version. Pagination Styler for WooCommerce is not working correctly with older versions.'
            )
        ),
    );
    protected $global_settings = array(
        'fontawesome_frontend_disable',
        'fontawesome_frontend_version'
    );
    function __construct () {
        $this->info = array(
            'id'          => 6,
            'lic_id'      => 41,
            'version'     => BeRocket_pagination_version,
            'plugin'      => '',
            'slug'        => '',
            'key'         => '',
            'name'        => '',
            'plugin_name' => 'pagination',
            'has_premium' => false,
            'full_name'   => 'Pagination Styler for WooCommerce',
            'norm_name'   => 'Pagination Styler',
            'price'       => '',
            'domain'      => 'pagination-styler-for-woocommerce',
            'templates'   => pagination_TEMPLATE_PATH,
            'plugin_file' => BeRocket_pagination_file,
            'plugin_dir'  => __DIR__,
        );
        $this->defaults = array (
            'pagination_design' => 'manual',
            'general_settings' => array (
                'use_next_prev' => '1',
                'pos_next_prev' => 'around_pagination',
                'page_end_size' => '3',
                'page_mid_size' => '3',
                'use_dots' => '1',
                'show_page_summary' => '',
                'page_summary_format' => 'long',
            ),
            'style_settings' => array (
                'style' => 'default',
                'arrow_gap' => '0',
                'use_styles' => array (),
                'buttons' => array (
                    'prev' => array (
                        'ul_li_a-span_style' => array (
                            'color' => '',
                            'background-color' => '',
                            'padding-top' => '',
                            'padding-bottom' => '',
                            'padding-left' => '',
                            'padding-right' => '',
                        ),
                        'ul_li_style' => array (
                            'border-top-width' => '',
                            'border-bottom-width' => '',
                            'border-left-width' => '',
                            'border-right-width' => '',
                            'border-top-left-radius' => '',
                            'border-top-right-radius' => '',
                            'border-bottom-right-radius' => '',
                            'border-bottom-left-radius' => '',
                            'margin-top' => '',
                            'margin-bottom' => '',
                            'margin-left' => '',
                            'margin-right' => '',
                            'border-color' => '',
                        ),
                        'ul_li_a-span_hover_style' => array (
                            'color' => '',
                            'background-color' => '',
                        ),
                        'ul_li_hover_style' => array (
                            'border-color' => '',
                        ),
                    ),
                    'next' => array (
                        'ul_li_a-span_style' => array (
                            'color' => '',
                            'background-color' => '',
                            'padding-top' => '',
                            'padding-bottom' => '',
                            'padding-left' => '',
                            'padding-right' => '',
                        ),
                        'ul_li_style' => array (
                            'border-top-width' => '',
                            'border-bottom-width' => '',
                            'border-left-width' => '',
                            'border-right-width' => '',
                            'border-top-left-radius' => '',
                            'border-top-right-radius' => '',
                            'border-bottom-right-radius' => '',
                            'border-bottom-left-radius' => '',
                            'margin-top' => '',
                            'margin-bottom' => '',
                            'margin-left' => '',
                            'margin-right' => '',
                            'border-color' => '',
                        ),
                        'ul_li_a-span_hover_style' => array (
                            'color' => '',
                            'background-color' => '',
                        ),
                        'ul_li_hover_style' => array (
                            'border-color' => '',
                        ),
                    ),
                    'dots' => array (
                        'ul_li_a-span_style' => array (
                            'color' => '',
                            'background-color' => '',
                            'padding-top' => '',
                            'padding-bottom' => '',
                            'padding-left' => '',
                            'padding-right' => '',
                        ),
                        'ul_li_style' => array (
                            'border-top-width' => '',
                            'border-bottom-width' => '',
                            'border-left-width' => '',
                            'border-right-width' => '',
                            'border-top-left-radius' => '',
                            'border-top-right-radius' => '',
                            'border-bottom-right-radius' => '',
                            'border-bottom-left-radius' => '',
                            'margin-top' => '',
                            'margin-bottom' => '',
                            'margin-left' => '',
                            'margin-right' => '',
                            'border-color' => '',
                        ),
                    ),
                    'current' => array (
                        'ul_li_a-span_style' => array (
                            'color' => '',
                            'background-color' => '',
                            'padding-top' => '',
                            'padding-bottom' => '',
                            'padding-left' => '',
                            'padding-right' => '',
                        ),
                        'ul_li_style' => array (
                            'border-top-width' => '',
                            'border-bottom-width' => '',
                            'border-left-width' => '',
                            'border-right-width' => '',
                            'border-top-left-radius' => '',
                            'border-top-right-radius' => '',
                            'border-bottom-right-radius' => '',
                            'border-bottom-left-radius' => '',
                            'margin-top' => '',
                            'margin-bottom' => '',
                            'margin-left' => '',
                            'margin-right' => '',
                            'border-color' => '',
                        ),
                    ),
                    'other' => array (
                        'ul_li_a-span_style' => array (
                            'color' => '',
                            'background-color' => '',
                            'padding-top' => '',
                            'padding-bottom' => '',
                            'padding-left' => '',
                            'padding-right' => '',
                        ),
                        'ul_li_style' => array (
                            'border-top-width' => '',
                            'border-bottom-width' => '',
                            'border-left-width' => '',
                            'border-right-width' => '',
                            'border-top-left-radius' => '',
                            'border-top-right-radius' => '',
                            'border-bottom-right-radius' => '',
                            'border-bottom-left-radius' => '',
                            'margin-top' => '',
                            'margin-bottom' => '',
                            'margin-left' => '',
                            'margin-right' => '',
                            'border-color' => '',
                        ),
                        'ul_li_a-span_hover_style' => array (
                            'color' => '',
                            'background-color' => '',
                        ),
                        'ul_li_hover_style' => array (
                            'border-color' => '',
                        ),
                    ),
                ),
                'pagination_pos' => 'center',
                'default_show' => array (
                    'after_products' => '1',
                    'before_products' => '',
                ),
                'fixed_position' => array (
                    'top' => '',
                    'bottom' => '0',
                    'left' => '',
                    'right' => '',
                ),
                'buffer_top' => '700',
                'bottom_position' => '10',
                'ul_style' => array (
                    'background-color' => '',
                    'border-color' => '#d3ced2',
                    'border-top-width' => '1',
                    'border-bottom-width' => '1',
                    'border-left-width' => '1',
                    'border-right-width' => '0',
                    'padding-top' => '0',
                    'padding-bottom' => '0',
                    'padding-left' => '0',
                    'padding-right' => '0',
                    'border-top-left-radius' => '0',
                    'border-top-right-radius' => '0',
                    'border-bottom-right-radius' => '0',
                    'border-bottom-left-radius' => '0',
                ),
                'ul_li_style' => array (
                    'border-color' => '#d3ced2',
                    'border-top-width' => '0',
                    'border-bottom-width' => '0',
                    'border-left-width' => '0',
                    'border-right-width' => '1',
                    'border-top-left-radius' => '0',
                    'border-top-right-radius' => '0',
                    'border-bottom-right-radius' => '0',
                    'border-bottom-left-radius' => '0',
                    'margin-top' => '0',
                    'margin-bottom' => '0',
                    'margin-left' => '0',
                    'margin-right' => '0',
                    'float' => 'left',
                ),
                'ul_li_hover_style' => array (
                    'border-color' => '#d3ced2',
                ),
                'ul_li_a-span_style' => array (
                    'color' => '#333',
                    'background-color' => '',
                    'padding-top' => '10',
                    'padding-bottom' => '10',
                    'padding-left' => '10',
                    'padding-right' => '10',
                ),
                'ul_li_a-span_hover_style' => array (
                    'color' => '#8a7e88',
                    'background-color' => '#ebe9eb',
                ),
            ),
            'text_settings' => array (
                'dots_prev_icon' => 'fa-ellipsis-h',
                'dots_prev_text' => '…',
                'dots_next_icon' => 'fa-ellipsis-h',
                'dots_next_text' => '…',
                'prev_icon' => 'fa-angle-double-left',
                'next_icon' => 'fa-angle-double-right',
                'prev_text' => '«',
                'next_text' => '»',
                'current_page' => '%PAGE%',
                'page' => '%PAGE%',
                'first_page_icon' => '',
                'first_page' => '1',
                'last_page_icon' => '',
                'last_page' => '%LAST%',
            ),
            'javascript_settings' => array (
                'page_load' => '',
                'custom_css' => '',
            ),
            'fontawesome_frontend_disable' => '',
            'fontawesome_frontend_version' => 'fontawesome5',
        );
        $this->values = array(
            'settings_name' => 'br-pagination-options',
            'option_page'   => 'br-pagination',
            'ui_version'     => 2,
            'show_plugin_recommendations' => true,
            'premium_slug'  => 'woocommerce-pagination-styler',
            'free_slug'     => 'pagination-styler-for-woocommerce',
            'hpos_comp'     => true
        );
        $this->feature_list = array();
        $this->framework_data['fontawesome_frontend'] = true;
        parent::__construct( $this );
        if( $this->check_framework_version() ) {
            if ( $this->init_validation() ) {
                $options = $this->get_option();
                add_action ( 'wp_footer', array( $this, 'wp_footer_script' ) );
                $options_global = $this->get_option();
                $style_options = $options_global['style_settings'];
            }
        } else {
            add_filter( 'berocket_display_additional_notices', array(
                $this,
                'old_framework_notice'
            ) );
        }
    }
    function init_validation() {
        return parent::init_validation() && $this->check_framework_version();
    }
    function check_framework_version() {
        return ( ! empty(BeRocket_Framework::$framework_version) && version_compare(BeRocket_Framework::$framework_version, 2.1, '>=') );
    }
    function old_framework_notice($notices) {
        $notices[] = array(
            'start'         => 0,
            'end'           => 0,
            'name'          => $this->info[ 'plugin_name' ].'_old_framework',
            'html'          => __('<strong>Please update all BeRocket plugins to the most recent version. Pagination Styler for WooCommerce is not working correctly with older versions.</strong>', 'pagination-styler-for-woocommerce'),
            'righthtml'     => '',
            'rightwidth'    => 0,
            'nothankswidth' => 0,
            'contentwidth'  => 1600,
            'subscribe'     => false,
            'priority'      => 10,
            'height'        => 50,
            'repeat'        => false,
            'repeatcount'   => 1,
            'image'         => array(
                'local'  => '',
                'width'  => 0,
                'height' => 0,
                'scale'  => 1,
            )
        );
        return $notices;
    }
    public function init () {
        parent::init();
        $options = $this->get_option();
        $style_options = $options['style_settings'];
        wp_register_style( 'berocket_pagination_style', plugins_url( 'css/pagination.css', __FILE__ ), "", BeRocket_pagination_version );
        wp_enqueue_style( 'berocket_pagination_style' );
        if ( 'manual' !== BeRocket_Pagination_Presets::selected( $options ) ) {
            BeRocket_Pagination_Presets::enqueue();
        }
        wp_enqueue_script( 'berocket_pagination_script', plugins_url( 'js/pagination_styler.js', __FILE__ ), array( 'jquery' ), BeRocket_pagination_version );
        remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
        if ( $style_options['style'] != 'default' || $style_options['default_show']['after_products'] ) {
            add_action ( 'woocommerce_after_shop_loop', 'berocket_pagination', 10 );
        }
        if ( $style_options['style'] == 'default' && $style_options['default_show']['before_products'] ) {
            add_action ( 'woocommerce_before_shop_loop', 'berocket_pagination', 80 );
        }
        add_filter ( 'woocommerce_pagination_args', array( $this, 'set_pagination_settings' ) );
        // Run before WooCommerce adds Product Collection navigation directives (priority 10).
        add_filter( 'render_block_core/query-pagination', array( $this, 'render_block_pagination' ), 5, 3 );
        add_filter( 'render_block', array( $this, 'before_block_loop_hooks' ), 9, 2 );
        add_filter( 'render_block', array( $this, 'after_block_loop_hooks' ), 11 );
    }
    public function before_block_loop_hooks( $content, $block ) {
        $this->block_pagination_loop_stack[] = $this->block_pagination_loop;
        // WooCommerce's archive compatibility layer invokes classic loop hooks at priority 10.
        $this->block_pagination_loop = ! empty( $block['attrs']['isInherited'] )
            && in_array( $block['blockName'], array( 'woocommerce/product-template', 'core/post-template' ), true );
        return $content;
    }
    public function after_block_loop_hooks( $content ) {
        $this->block_pagination_loop = array_pop( $this->block_pagination_loop_stack );
        return $content;
    }
    public function render_block_pagination( $content, $block, $instance ) {
        $query = isset( $instance->context['query'] ) ? $instance->context['query'] : array();
        if ( empty( $content ) || ! class_exists( 'WP_HTML_Tag_Processor' )
            || ( empty( $query['isProductCollectionBlock'] ) && ( ! isset( $query['postType'] ) || 'product' !== $query['postType'] ) ) ) {
            return $content;
        }
        $wrapper = new WP_HTML_Tag_Processor( $content );
        if ( ! $wrapper->next_tag( 'NAV' ) ) {
            return $content;
        }
        global $wp_query;
        $page_key = isset( $instance->context['queryId'] ) ? 'query-' . $instance->context['queryId'] . '-page' : 'query-page';
        if ( ! empty( $query['inherit'] ) ) {
            $current = max( 1, (int) get_query_var( 'paged' ) );
            $total = (int) $wp_query->max_num_pages;
            $base = str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) );
        } else {
            $current = isset( $_GET[ $page_key ] ) ? max( 1, (int) $_GET[ $page_key ] ) : 1;
            $block_query = new WP_Query( build_query_vars_from_query_block( $instance, $current ) );
            $total = (int) $block_query->max_num_pages;
            // Keep other collections, filters and sorting; change only this collection's page.
            $base = str_replace( 999999999, '%#%', add_query_arg( $page_key, 999999999, remove_query_arg( 'add-to-cart' ) ) );
        }
        if ( ! empty( $query['pages'] ) ) {
            $total = min( $total, (int) $query['pages'] );
        }
        if ( $total < 2 ) {
            return '';
        }
        ob_start();
        berocket_pagination( array( 'total' => $total, 'current' => $current, 'base' => $base, 'format' => '', 'add_args' => array() ) );
        $pagination = new WP_HTML_Tag_Processor( ob_get_clean() );
        $pagination->next_tag( 'NAV' );
        // Retain the block's anchor, styles and navigation attributes on our existing wrapper.
        foreach ( $wrapper->get_attribute_names_with_prefix( '' ) as $attribute ) {
            if ( 'class' !== $attribute ) {
                $value = $wrapper->get_attribute( $attribute );
                if ( 'style' === $attribute ) {
                    $value = rtrim( (string) $value, ';' ) . ';' . $pagination->get_attribute( 'style' );
                }
                $pagination->set_attribute( $attribute, $value );
            }
        }
        foreach ( preg_split( '/\s+/', (string) $wrapper->get_attribute( 'class' ) ) as $class ) {
            if ( '' !== $class ) {
                $pagination->add_class( $class );
            }
        }
        $pagination->add_class( 'wp-block-query-pagination' );
        $core_navigation = false;
        while ( $wrapper->next_tag( 'A' ) ) {
            if ( 'core/query::actions.navigate' === $wrapper->get_attribute( 'data-wp-on--click' ) ) {
                $core_navigation = true;
                break;
            }
        }
        while ( $pagination->next_tag() ) {
            if ( 'A' === $pagination->get_tag() ) {
                if ( $pagination->has_class( 'prev' ) ) {
                    $pagination->add_class( 'wp-block-query-pagination-previous' );
                } elseif ( $pagination->has_class( 'next' ) ) {
                    $pagination->add_class( 'wp-block-query-pagination-next' );
                }
                if ( $core_navigation ) {
                    $pagination->set_attribute( 'data-wp-on--click', 'core/query::actions.navigate' );
                    $pagination->set_attribute( 'data-wp-key', 'berocket-pagination-' . md5( $pagination->get_attribute( 'href' ) ) );
                }
            } elseif ( 'SPAN' === $pagination->get_tag() && $pagination->has_class( 'current' ) ) {
                $pagination->set_attribute( 'aria-current', 'page' );
            }
        }
        return $pagination->get_updated_html();
    }
    public function admin_init () {
        parent::admin_init();
        $this->update_from_not_framework();
        wp_enqueue_script( 'berocket_pagination_admin_script', plugins_url( 'js/admin.js', __FILE__ ), array( 'jquery' ), BeRocket_pagination_version );
        wp_register_style( 'berocket_pagination_admin_style', plugins_url( 'css/admin.css', __FILE__ ), "", BeRocket_pagination_version );
        wp_enqueue_style( 'berocket_pagination_admin_style' );
        BeRocket_Pagination_Presets::enqueue();
    }
    public function update_from_not_framework() {
        $update_option = false;
        $options = $this->get_option();
        $settings_list = array('general_settings', 'style_settings', 'text_settings', 'javascript_settings');
        foreach($settings_list as $setting_list) {
            $settings = get_option('br_pagination_'.$setting_list);
            if( ! empty($settings) && is_array($settings) ) {
                $update_option = true;
                $options[$setting_list] = $settings;
                delete_option('br_pagination_'.$setting_list);
            }
        }
        if($update_option) {
        }
        $options = $this->recursive_array_set( $this->defaults, $options );
        update_option($this->values[ 'settings_name' ], $options);
    }
    public function set_styles () {
        $options_global = $this->get_option();
        $style_options = $options_global['style_settings'];
        echo '<style>';
        echo '.woocommerce-pagination.berocket_pagination {';
        if ( $style_options['style'] == 'default' ) {
            echo 'text-align: '.$style_options['pagination_pos'].'!important;';
            echo 'clear: both;';
        } else if ( $style_options['style'] == 'fixed' ) {
            echo 'line-height: 0;';
            echo 'position: fixed;';
            self::array_to_style ( $style_options['fixed_position'] );
            echo 'z-index: 99999;';
        } else if ( $style_options['style'] == 'bottom' ) {
            echo 'text-align: '.$style_options['pagination_pos'].'!important;';
        }
        echo '}';
        if ( 'manual' === BeRocket_Pagination_Presets::selected( $options_global ) ) {
            echo '.woocommerce-pagination.berocket_pagination ul{';
            self::array_to_style ( $style_options['ul_style'] );
            echo '}';
            echo '.woocommerce-pagination.berocket_pagination ul li{';
            self::array_to_style ( $style_options['ul_li_style'] );
            echo '}';
            echo '.woocommerce-pagination.berocket_pagination ul li:hover{';
            self::array_to_style ( $style_options['ul_li_hover_style'] );
            echo '}';
            echo '.woocommerce-pagination.berocket_pagination ul li > a, .woocommerce-pagination.berocket_pagination ul li > span{';
            self::array_to_style ( $style_options['ul_li_a-span_style'] );
            echo '}';
            echo '.woocommerce-pagination.berocket_pagination ul li > a:hover, .woocommerce-pagination.berocket_pagination ul li > span.current{';
            self::array_to_style ( $style_options['ul_li_a-span_hover_style'] );
            echo '}';
            if( isset($style_options['use_styles']) && is_array($style_options['use_styles']) ) {
                foreach($style_options['use_styles'] as $style_id) {
                    if( isset($style_options['buttons'][$style_id]['ul_li_style']) && is_array($style_options['buttons'][$style_id]['ul_li_style']) ) {
                        echo '.woocommerce-pagination.berocket_pagination ul li.'.$style_id.'{';
                        self::array_to_style ( $style_options['buttons'][$style_id]['ul_li_style'] );
                        echo '}';
                    }
                    if( isset($style_options['buttons'][$style_id]['ul_li_hover_style']) && is_array($style_options['buttons'][$style_id]['ul_li_hover_style']) ) {
                        echo '.woocommerce-pagination.berocket_pagination ul li.'.$style_id.':hover{';
                        self::array_to_style ( $style_options['buttons'][$style_id]['ul_li_hover_style'] );
                        echo '}';
                    }
                    if( isset($style_options['buttons'][$style_id]['ul_li_a-span_style']) && is_array($style_options['buttons'][$style_id]['ul_li_a-span_style']) ) {
                        echo '.woocommerce-pagination.berocket_pagination ul li.'.$style_id.' > a, .woocommerce-pagination.berocket_pagination ul li.'.$style_id.' > span{';
                        self::array_to_style ( $style_options['buttons'][$style_id]['ul_li_a-span_style'] );
                        echo '}';
                    }
                    if( isset($style_options['buttons'][$style_id]['ul_li_a-span_hover_style']) && is_array($style_options['buttons'][$style_id]['ul_li_a-span_hover_style']) ) {
                        echo '.woocommerce-pagination.berocket_pagination ul li.'.$style_id.' > a:hover, .woocommerce-pagination.berocket_pagination ul li.'.$style_id.' > span.current{';
                        self::array_to_style ( $style_options['buttons'][$style_id]['ul_li_a-span_hover_style'] );
                        echo '}';
                    }
                }
            }
        }
        $javascript_options = $options_global['javascript_settings'];
        echo $javascript_options['custom_css'];
        echo '</style>';
    }
    public static function array_to_style ( $styles ) {
        $color = array( 'color', 'background-color', 'border-color' );
        $size = array( 'border-top-width', 'border-bottom-width', 'border-left-width', 'border-right-width',
            'padding-top', 'padding-bottom', 'padding-left', 'padding-right',
            'border-top-left-radius', 'border-top-right-radius', 'border-bottom-right-radius', 'border-bottom-left-radius',
            'margin-top', 'margin-bottom', 'margin-left', 'margin-right', 'top', 'bottom', 'left', 'right' );
        $border_color = array('border-color');
        $border_width = array('border-width', 'border-top-width', 'border-bottom-width', 'border-left-width', 'border-right-width');
        $has_border_color = $has_border_width = false;
        foreach( $styles as $name => $value ) {
            if ( isset( $value ) ) {
                if ( ! $has_border_color && in_array( $name, $border_color ) ) {
                    $has_border_color = true;
                }
                if ( ! $has_border_width && in_array( $name, $border_width ) ) {
                    $has_border_width = true;
                }
                if ( in_array( $name, $color ) ) {
                    if( ! empty($value) ) {
                        if ( $value[0] != '#' ) {
                            $value = '#' . $value;
                        }
                        echo $name . ':' . $value . '!important;';
                    }
                } else if ( in_array( $name, $size ) ) {
                    if ( strpos( $value, '%' ) || strpos( $value, 'em' ) || strpos( $value, 'px' ) ) {
                        echo $name . ':' . $value . '!important;';
                    } else {
                        echo $name . ':' . $value . 'px!important;';
                    }
                } else {
                    echo $name . ':' . $value . '!important;';
                }
            }
        }
        if( $has_border_color && $has_border_width ) {
            echo 'border-style:solid!important;';
        }
    }
    public function wp_footer_script() {
        $options_global = $this->get_option();
        $style_options = $options_global['style_settings'];
        $javascript_options = $options_global['javascript_settings'];
        echo '<script>';
        echo 'jQuery(document).ready( function () { ';
        echo $javascript_options['page_load'];
        echo '});';
        if ( $style_options['style'] == 'bottom' ) {
            ?>
            function bottom_style_set() {
                jQuery('.woocommerce-pagination.berocket_pagination').each(function() {
                    var bottom_position = <?php echo $style_options['bottom_position']; ?>;
                    var $block = jQuery(this);
                    var $pagination = $block.find('.br-pagination-content');
                    if (!$pagination.length) { $pagination = $block.find('ul'); }
                    if (!$block.length || !$pagination.length) { return; }
                    var pagination_height = $pagination.outerHeight(true);
                    var pagination_width = $pagination.outerWidth(true);
                    var pagination_pos = '<?php echo $style_options['pagination_pos']; ?>';
                    if( pagination_pos == 'left' ) {
                        var left_pos = 0;
                    } else if( pagination_pos == 'right' ) {
                        var left_pos = $block.outerWidth(true) - pagination_width;
                    } else {
                        var left_pos = ($block.outerWidth(true) - pagination_width) / 2;
                    }
                    var full_left_pos = left_pos + $block.offset().left;
                    $block.css('position', 'relative').width('initial').height(pagination_height);

                    var bufferTop = <?php echo $style_options['buffer_top']; ?>;
                    var top = $block.offset().top;
                    var height = $block.innerHeight();
                    var padding_top = parseFloat($block.css('padding-top'));
                    var scrolled = jQuery(window).scrollTop() + jQuery(window).height();

                    var first_top = bufferTop + padding_top;
                    var first_position = bufferTop - top - bottom_position - pagination_height;

                    var second_top = top + height + bottom_position;
                    var second_position = bottom_position;
                    var third_position = 0;
                    if ( scrolled < first_top ) {
                        $pagination.css( { 'position': 'absolute', 'top': first_position, 'bottom': '', 'left': left_pos } );
                    } else if ( scrolled < second_top ) {
                        $pagination.css( { 'position': 'fixed', 'bottom': second_position, 'top': '', 'left': full_left_pos } );
                    } else {
                        $pagination.css( { 'position': 'absolute', 'bottom': third_position, 'top': '', 'left': left_pos } );
                    }
                });
            }
            bottom_style_set();
            jQuery(window).scroll(bottom_style_set);
            jQuery(window).on('resize', bottom_style_set);
            jQuery(document).on("berocket_lmp_end berocket_ajax_filtering_end", bottom_style_set);
            <?php
        }
        echo '</script>';
    }

    public function set_pagination_settings ( $args ) {
        $options_global = $this->get_option();
        $options = $options_global['general_settings'];
        $text_options = $options_global['text_settings'];
        $args['prev_next']  = $options['use_next_prev'];
        $args['end_size']   = $options['page_end_size'];
        $args['mid_size']   = $options['page_mid_size'];
        $prev_icon = '<i class= "fa '.$text_options['prev_icon'].'"></i>';
        $next_icon = '<i class= "fa '.$text_options['next_icon'].'"></i>';
        $dots_prev_icon = '<i class="fa '.$text_options['dots_prev_icon'].'"></i>';
        $dots_next_icon = '<i class="fa '.$text_options['dots_next_icon'].'"></i>';
        $first_page_icon = '<i class="fa '.$text_options['first_page_icon'].'"></i>';
        $last_page_icon = '<i class="fa '.$text_options['last_page_icon'].'"></i>';
        $args['prev_text']   = str_replace( '%ICON%', $prev_icon, $text_options['prev_text'] );
        $args['next_text']   = str_replace( '%ICON%', $next_icon, $text_options['next_text'] );
        $args['dots_prev_text'] = str_replace( '%ICON%', $dots_prev_icon, $text_options['dots_prev_text'] );
        $args['dots_next_text'] = str_replace( '%ICON%', $dots_next_icon, $text_options['dots_next_text'] );
        $args['first_page'] = str_replace( '%ICON%', $first_page_icon, $text_options['first_page'] );
        $args['last_page'] = str_replace( '%ICON%', $last_page_icon, $text_options['last_page'] );
        $args['current_page'] = $text_options['current_page'];
        $args['page'] = $text_options['page'];
        return apply_filters( 'berocket_pagination_styler_page_data', $args );
    }
    public function admin_settings( $tabs_info = array(), $data = array() ) {
        parent::admin_settings(
            array(
                'General' => array(
                    'icon' => 'cog',
                    'name' => __('General', 'pagination-styler-for-woocommerce'),
                ),
                'Style' => array(
                    'icon' => 'eye',
                    'name' => __('Style', 'pagination-styler-for-woocommerce'),
                ),
                'Text' => array(
                    'icon' => 'align-center',
                    'name' => __('Text', 'pagination-styler-for-woocommerce'),
                ),
                'Custom CSS/JavaScript' => array(
                    'icon' => 'css3',
                    'name' => __('Custom CSS/JavaScript', 'pagination-styler-for-woocommerce'),
                ),
            ),
            array(
            'General' => array(
                'use_next_prev' => array(
                    "label"     => __('Enable previous and next buttons on pagination', 'pagination-styler-for-woocommerce'),
                    "type"      => "checkbox",
                    "name"      => array("general_settings", "use_next_prev"),
                    "value"     => '1',
                ),
                'pos_next_prev' => array(
                    "label"    => __( 'Previous and next buttons position', "pagination-styler-for-woocommerce" ),
                    "name"     => array("general_settings", "pos_next_prev"),
                    "type"     => "selectbox",
                    "options"  => array(
                        array('value' => 'around_pagination', 'text' => __('Around pagination', 'pagination-styler-for-woocommerce')),
                        array('value' => 'around_central', 'text' => __('Around central page', 'pagination-styler-for-woocommerce')),
                        array('value' => 'around_current', 'text' => __('Around current page', 'pagination-styler-for-woocommerce')),
                    ),
                    "value"    => '',
                ),
                'page_end_size' => array(
                    "label"     => __('First and last button count in pagination', 'pagination-styler-for-woocommerce'),
                    "type"      => "number",
                    "name"      => array("general_settings", "page_end_size"),
                    "value"     => '1',
                    "extra"     => "min='0'"
                ),
                'page_mid_size' => array(
                    "label"     => __('Button count around current page', 'pagination-styler-for-woocommerce'),
                    "type"      => "number",
                    "name"      => array("general_settings", "page_mid_size"),
                    "value"     => '1',
                    "extra"     => "min='0'"
                ),
                'use_dots' => array(
                    "label"     => __('Enable pagination dots', 'pagination-styler-for-woocommerce'),
                    "type"      => "checkbox",
                    "name"      => array("general_settings", "use_dots"),
                    "value"     => '1',
                ),
                'show_page_summary' => array(
                    'label' => __( 'Show page summary', 'pagination-styler-for-woocommerce' ),
                    'type' => 'checkbox',
                    'name' => array( 'general_settings', 'show_page_summary' ),
                    'value' => '1',
                    'label_for' => __( 'Display the current and total page counts next to pagination, including when there is only one page.', 'pagination-styler-for-woocommerce' ),
                ),
                'page_summary_format' => array(
                    'label' => '<label for="br-pagination-summary-format">' . esc_html__( 'Page summary format', 'pagination-styler-for-woocommerce' ) . '</label>',
                    'type' => 'selectbox',
                    'name' => array( 'general_settings', 'page_summary_format' ),
                    'extra' => 'id="br-pagination-summary-format"',
                    'options' => array(
                        array( 'value' => 'long', 'text' => __( 'Page 2 of 5', 'pagination-styler-for-woocommerce' ) ),
                        array( 'value' => 'short', 'text' => __( '2 / 5', 'pagination-styler-for-woocommerce' ) ),
                    ),
                    'value' => 'long',
                ),
            ),
            'Style' => array(
                'pagination_design' => array(
                    'label' => '',
                    'section' => 'design',
                ),
                'style' => array(
                    "label"    => __( 'Pagination style', "pagination-styler-for-woocommerce" ),
                    "name"     => array("style_settings", "style"),
                    "type"     => "selectbox",
                    "options"  => array(
                        array('value' => 'default', 'text' => __('Default', 'pagination-styler-for-woocommerce')),
                        array('value' => 'fixed', 'text' => __('Fixed', 'pagination-styler-for-woocommerce')),
                        array('value' => 'bottom', 'text' => __('Bottom', 'pagination-styler-for-woocommerce')),
                    ),
                    "class"    => 'berocket_pagination_type',
                    "value"    => '',
                ),
                'pagination_pos' => array(
                    "label"    => __( 'Position', "pagination-styler-for-woocommerce" ),
                    "name"     => array("style_settings", "pagination_pos"),
                    "type"     => "selectbox",
                    "options"  => array(
                        array('value' => 'center', 'text' => __('Center', 'pagination-styler-for-woocommerce')),
                        array('value' => 'left', 'text' => __('Left', 'pagination-styler-for-woocommerce')),
                        array('value' => 'right', 'text' => __('Right', 'pagination-styler-for-woocommerce')),
                    ),
                    "tr_class" => 'berocket_pagination_type_blocks berocket_pagination_type_default berocket_pagination_type_bottom',
                    "value"    => '',
                ),
                'default_show' => array(
                    "label"    => __( 'Position for pagination', "pagination-styler-for-woocommerce" ),
                    "items"    => array(
                        'after_products' => array(
                            "label_for" => __('After products', 'pagination-styler-for-woocommerce'),
                            "type"      => "checkbox",
                            "name"      => array("style_settings", "default_show", "after_products"),
                            "value"     => '1',
                        ),
                        'before_products' => array(
                            "label_for" => __('Before products', 'pagination-styler-for-woocommerce'),
                            "type"      => "checkbox",
                            "name"      => array("style_settings", "default_show", "before_products"),
                            "value"     => '1',
                        ),
                    ),
                    'tr_class' => 'berocket_pagination_type_blocks berocket_pagination_type_default',
                ),
                'fixed_position' => array(
                    "label"    => __( 'Position', "pagination-styler-for-woocommerce" ),
                    "items"    => array(
                        'top' => array(
                            "label_be_for"=> __('Top: ', 'pagination-styler-for-woocommerce'),
                            "type"      => "text",
                            "name"      => array("style_settings", "fixed_position", "top"),
                            "value"     => '1',
                        ),
                        'bottom' => array(
                            "label_be_for"=> __('Bottom: ', 'pagination-styler-for-woocommerce'),
                            "type"      => "text",
                            "name"      => array("style_settings", "fixed_position", "bottom"),
                            "value"     => '1',
                        ),
                        'left' => array(
                            "label_be_for"=> __('Left: ', 'pagination-styler-for-woocommerce'),
                            "type"      => "text",
                            "name"      => array("style_settings", "fixed_position", "left"),
                            "value"     => '1',
                        ),
                        'right' => array(
                            "label_be_for"=> __('Right: ', 'pagination-styler-for-woocommerce'),
                            "type"      => "text",
                            "name"      => array("style_settings", "fixed_position", "right"),
                            "value"     => '1',
                        ),
                    ),
                    'tr_class' => 'berocket_pagination_type_blocks berocket_pagination_type_fixed',
                ),
                'buffer_top' => array(
                    "label"     => __('Text for dots Previous', 'pagination-styler-for-woocommerce'),
                    "type"      => "number",
                    "name"      => array("style_settings", "buffer_top"),
                    "extra"     => 'min="0"',
                    "tr_class"  => "berocket_pagination_type_blocks berocket_pagination_type_bottom",
                    "value"     => '',
                ),
                'bottom_position' => array(
                    "label"     => __('Padding from bottom', 'pagination-styler-for-woocommerce'),
                    "type"      => "number",
                    "name"      => array("style_settings", "bottom_position"),
                    "extra"     => 'min="0"',
                    "tr_class"  => "berocket_pagination_type_blocks berocket_pagination_type_bottom",
                    "value"     => '',
                ),
                'float' => array(
                    "label"    => __( 'Buttons orientation', "pagination-styler-for-woocommerce" ),
                    "name"     => array("style_settings", "ul_li_style", "float"),
                    "type"     => "selectbox",
                    "options"  => array(
                        array('value' => 'left', 'text' => __('Horizontal', 'pagination-styler-for-woocommerce')),
                        array('value' => 'none', 'text' => __('Vertical', 'pagination-styler-for-woocommerce')),
                    ),
                    "value"    => '',
                ),
                'arrow_gap' => array(
                    'label' => '<label for="br-pagination-arrow-gap">' . esc_html__( 'Spacing between arrows and page numbers', 'pagination-styler-for-woocommerce' ) . '</label>',
                    'type' => 'number',
                    'name' => array( 'style_settings', 'arrow_gap' ),
                    'class' => 'small-text',
                    'extra' => 'id="br-pagination-arrow-gap" min="0" max="64" step="1"',
                    'value' => '0',
                    'label_for' => __( 'Pixels. Use 0 for the default spacing.', 'pagination-styler-for-woocommerce' ),
                ),
                'style_section' => array(
                    "label"     => "",
                    "section"   => 'style',
                    'tr_class'  => 'br-pagination-manual-styles',
                ),
            ),
            'Text' => array(
                'dots_prev_icon' => array(
                    "label"     => __('Text for dots Previous', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "dots_prev_icon"),
                    "value"     => '1',
                ),
                'dots_prev_text' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "dots_prev_text"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
                'dots_next_icon' => array(
                    "label"     => __('Text for dots Next', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "dots_next_icon"),
                    "value"     => '1',
                ),
                'dots_next_text' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "dots_next_text"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
                'prev_icon' => array(
                    "label"     => __('Text for Previous button', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "prev_icon"),
                    "value"     => '1',
                ),
                'prev_text' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "prev_text"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
                'next_icon' => array(
                    "label"     => __('Text for Next button', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "next_icon"),
                    "value"     => '1',
                ),
                'next_text' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "next_text"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
                'current_page' => array(
                    "label"     => __('Text for current page', 'pagination-styler-for-woocommerce'),
                    "type"      => "text",
                    "name"      => array("text_settings", "current_page"),
                    "value"     => '',
                    "label_for" => __( '%PAGE% - Page number', 'pagination-styler-for-woocommerce' )
                ),
                'page' => array(
                    "label"     => __('Text for page', 'pagination-styler-for-woocommerce'),
                    "type"      => "text",
                    "name"      => array("text_settings", "page"),
                    "value"     => '',
                    "label_for" => __( '%PAGE% - Page number', 'pagination-styler-for-woocommerce' )
                ),
                'first_page_icon' => array(
                    "label"     => __('Text for first page', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "first_page_icon"),
                    "value"     => '1',
                ),
                'first_page' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "first_page"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%LAST% - Last page number. %ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
                'last_page_icon' => array(
                    "label"     => __('Text for last page', 'pagination-styler-for-woocommerce'),
                    "type"      => "fa",
                    "name"      => array("text_settings", "last_page_icon"),
                    "value"     => '1',
                ),
                'last_page' => array(
                    "label"     => '',
                    "type"      => "text",
                    "name"      => array("text_settings", "last_page"),
                    "value"     => '',
                    'tr_class'  => 'br-pagination-text-with-icon',
                    "label_for" => __( '%LAST% - Last page number. %ICON% - use selected Font Awesome icon', 'pagination-styler-for-woocommerce' )
                ),
            ),
            'Custom CSS/JavaScript' => array(
                array(
                    "label"   => __("Custom CSS", 'pagination-styler-for-woocommerce'),
                    "name"    => array("javascript_settings", "custom_css"),
                    "type"    => "textarea",
                    "value"   => "",
                ),
                array(
                    "label"   => __("JavaScript on Page Load", 'pagination-styler-for-woocommerce'),
                    "name"    => array("javascript_settings", "page_load"),
                    "type"    => "textarea",
                    "value"   => "",
                ),
            ),
        ) );
    }
    public function section_design( $data, $options_global ) {
        return BeRocket_Pagination_Presets::field( $options_global );
    }

    public function save_settings_callback( $settings ) {
        if ( is_array( $settings ) && array_key_exists( 'pagination_design', $settings ) ) {
            $saved = $this->get_option();
            if ( ! isset( $settings['style_settings'] ) || ! is_array( $settings['style_settings'] ) ) {
                $settings['style_settings'] = array();
            }
            // Retain visual fields omitted by the legacy form; explicit edits and
            // empty resets still go through the native sanitizer below.
            foreach ( array( 'ul_style', 'ul_li_style', 'ul_li_hover_style', 'ul_li_a-span_style', 'ul_li_a-span_hover_style', 'buttons' ) as $key ) {
                $posted = $settings['style_settings'][$key] ?? array();
                if ( is_array( $posted ) && isset( $saved['style_settings'][$key] ) && is_array( $saved['style_settings'][$key] ) ) {
                    $settings['style_settings'][$key] = array_replace_recursive( $saved['style_settings'][$key], $posted );
                }
            }
        }
        return parent::save_settings_callback( $settings );
    }

    public function sanitize_option( $input ) {
        if ( is_array( $input ) ) {
            $input['pagination_design'] = BeRocket_Pagination_Presets::selected( $input );
            if ( isset( $input['general_settings'] ) && is_array( $input['general_settings'] ) ) {
                $input['general_settings']['page_summary_format'] = berocket_pagination_summary_format( $input['general_settings']['page_summary_format'] ?? '' );
            }
            if ( isset( $input['style_settings'] ) && is_array( $input['style_settings'] ) ) {
                $input['style_settings']['arrow_gap'] = (string) berocket_pagination_arrow_gap( $input['style_settings']['arrow_gap'] ?? '' );
            }
        }
        return parent::sanitize_option( $input );
    }

    public function section_style($data, $options_global) {
        ob_start();
        $options = br_get_value_from_array($options_global, 'style_settings');
        $settings_name = $this->values['settings_name'];
        include('templates/style_section.php');
        return '<td colspan="2">' . ob_get_clean() . '</td>';
    }

    public function option_page_capability($capability = '') {
        return 'manage_berocket_pagination_styler';
    }
}

new BeRocket_Pagination;
