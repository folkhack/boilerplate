<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! class_exists( 'WP_Bootstrap_Navwalker' ) ) {

    /**
     * Bootstrap 5-compatible WordPress menu walker.
     *
     * Keeps the public class name stable for existing wp_nav_menu() calls, while
     * keeping the implementation owned by the Boilerplate theme instead of a
     * pasted-in upstream compatibility file.
     */
    class WP_Bootstrap_Navwalker extends Walker_Nav_Menu {

        /**
         * Dropdown trigger IDs keyed by menu depth.
         *
         * WordPress calls start_el() before start_lvl(), so the parent item can
         * store the ID that the next submenu should reference with aria-labelledby.
         *
         * @var array<int,string>
         */
        private $dropdown_ids_by_depth = [];

        /**
         * Link modifier classes that affect markup instead of remaining on <li>.
         *
         * @var array<int,string>
         */
        private $supported_link_modifier_classes = [
            'disabled',
            'dropdown-header',
            'dropdown-divider',
            'dropdown-item-text',
            'visually-hidden',
        ];

        /**
         * Starts a submenu list.
         *
         * @param string        $output Menu output, passed by reference.
         * @param int           $depth  Menu depth.
         * @param stdClass|null $args   wp_nav_menu() arguments.
         */
        public function start_lvl( &$output, $depth = 0, $args = null ) {

            $spacing = $this->get_spacing( $args );
            $indent  = str_repeat( $spacing['tab'], $depth );

            $classes = apply_filters(
                'nav_menu_submenu_css_class',
                [ 'dropdown-menu' ],
                $args,
                $depth
            );

            $atts = [
                'class' => implode( ' ', array_filter( $classes ) ),
            ];

            if( ! empty( $this->dropdown_ids_by_depth[ $depth ] ) ) {
                $atts['aria-labelledby'] = $this->dropdown_ids_by_depth[ $depth ];
            }

            $output .= $spacing['newline'] . $indent . '<ul' . $this->build_attributes( $atts ) . '>' . $spacing['newline'];
        }

        /**
         * Starts a menu item.
         *
         * @param string        $output Menu output, passed by reference.
         * @param WP_Post       $item   Menu item.
         * @param int           $depth  Menu depth.
         * @param stdClass|null $args   wp_nav_menu() arguments.
         * @param int           $id     Current item ID.
         */
        public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

            $spacing = $this->get_spacing( $args );
            $indent  = $depth ? str_repeat( $spacing['tab'], $depth ) : '';
            $classes = empty( $item->classes ) ? [] : (array) $item->classes;

            $args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

            $class_groups          = $this->split_item_classes( $classes, $depth );
            $classes               = $class_groups['item'];
            $icon_classes          = $class_groups['icons'];
            $link_modifier_classes = $class_groups['link_modifiers'];

            $has_children = $this->item_has_children( $args );
            $is_dropdown  = $this->is_dropdown_parent( $args, $depth );

            if( $has_children ) {
                $classes[] = 'dropdown';
            }

            if( $this->is_current_item( $classes ) ) {
                $classes[] = 'active';
            }

            $classes[] = 'menu-item-' . $item->ID;
            $classes[] = 'nav-item';
            $classes   = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );

            $item_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );

            $output .= $indent . '<li' . $this->build_attributes(
                [
                    'id'        => $item_id,
                    'class'     => implode( ' ', array_filter( $classes ) ),
                    'itemscope' => 'itemscope',
                    'itemtype'  => 'https://www.schema.org/SiteNavigationElement',
                ]
            ) . '>';

            if( $is_dropdown ) {
                $this->dropdown_ids_by_depth[ $depth ] = 'menu-item-dropdown-' . $item->ID;
            }

            $atts = $this->build_link_attributes( $item, $depth, $args, $is_dropdown );
            $atts = $this->apply_link_modifiers( $atts, $link_modifier_classes );
            $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

            $title = $this->build_item_title( $item, $args, $depth, $icon_classes, $link_modifier_classes );
            $type  = $this->get_link_modifier_type( $link_modifier_classes );

            $output .= apply_filters(
                'walker_nav_menu_start_el',
                $this->build_item_output( $title, $atts, $type, $args ),
                $item,
                $depth,
                $args
            );
        }

        /**
         * Tracks whether the current item has children before rendering it.
         *
         * @param object $element           Menu item object.
         * @param array  $children_elements Child menu items keyed by parent ID.
         * @param int    $max_depth         Maximum depth to render.
         * @param int    $depth             Current depth.
         * @param array  $args              Walker arguments.
         * @param string $output            Menu output, passed by reference.
         */
        public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {

            if( ! $element ) {
                return;
            }

            $id_field = $this->db_fields['id'];

            if( is_object( $args[0] ) ) {
                $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
            }

            parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
        }

        /**
         * wp_nav_menu() fallback output for admins when no menu is assigned.
         *
         * @param array $args wp_nav_menu() fallback arguments.
         * @return string|null
         */
        public static function fallback( $args ) {

            if( ! current_user_can( 'edit_theme_options' ) ) {
                return null;
            }

            $container       = empty( $args['container'] ) ? '' : $args['container'];
            $container_id    = empty( $args['container_id'] ) ? '' : $args['container_id'];
            $container_class = empty( $args['container_class'] ) ? '' : $args['container_class'];
            $menu_id         = empty( $args['menu_id'] ) ? '' : $args['menu_id'];
            $menu_class      = empty( $args['menu_class'] ) ? '' : $args['menu_class'];
            $text_domain     = defined( 'BP_TEXT_DOMAIN' ) ? BP_TEXT_DOMAIN : 'boilerplate';

            $output = '';

            if( $container ) {
                $output .= '<' . esc_attr( $container ) . self::static_build_attributes(
                    [
                        'id'    => $container_id,
                        'class' => $container_class,
                    ]
                ) . '>';
            }

            $output .= '<ul' . self::static_build_attributes(
                [
                    'id'    => $menu_id,
                    'class' => $menu_class,
                ]
            ) . '>';

            $output .= '<li class="nav-item">';
            $output .= '<a class="nav-link" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">';
            $output .= esc_html__( 'Add a menu', $text_domain );
            $output .= '</a>';
            $output .= '</li>';
            $output .= '</ul>';

            if( $container ) {
                $output .= '</' . esc_attr( $container ) . '>';
            }

            if( ! empty( $args['echo'] ) ) {
                echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                return null;
            }

            return $output;
        }

        /**
         * Returns indentation and newline characters based on wp_nav_menu spacing.
         *
         * @param stdClass|null $args wp_nav_menu() arguments.
         * @return array{tab:string,newline:string}
         */
        private function get_spacing( $args ) {

            if( is_object( $args ) && isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {

                return [
                    'tab'     => '',
                    'newline' => '',
                ];
            }

            return [
                'tab'     => "\t",
                'newline' => "\n",
            ];
        }

        /**
         * Splits WordPress menu item classes into semantic groups.
         *
         * @param array $classes Menu item classes.
         * @param int   $depth   Menu depth.
         * @return array{item:array,icons:array,link_modifiers:array}
         */
        private function split_item_classes( $classes, $depth ) {

            $item_classes          = [];
            $icon_classes          = [];
            $link_modifier_classes = [];

            foreach( $classes as $class ) {

                $class = trim( $class );

                if( '' === $class ) {
                    continue;
                }

                if( $this->is_icon_class( $class ) ) {
                    $icon_classes[] = $class;
                    continue;
                }

                if( $this->is_link_modifier_class( $class, $depth ) ) {
                    $link_modifier_classes[] = $class;
                    continue;
                }

                $item_classes[] = $class;
            }

            return [
                'item'           => $item_classes,
                'icons'          => $icon_classes,
                'link_modifiers' => $link_modifier_classes,
            ];
        }

        /**
         * Checks whether a class should be rendered as a Bootstrap/link behavior.
         *
         * @param string $class Menu class.
         * @param int    $depth Menu depth.
         * @return bool
         */
        private function is_link_modifier_class( $class, $depth ) {

            if( ! in_array( $class, $this->supported_link_modifier_classes, true ) ) {
                return false;
            }

            if( in_array( $class, [ 'dropdown-header', 'dropdown-divider', 'dropdown-item-text' ], true ) ) {
                return $depth > 0;
            }

            return true;
        }

        /**
         * Checks whether a class is a Bootstrap Icons class.
         *
         * @param string $class Menu class.
         * @return bool
         */
        private function is_icon_class( $class ) {

            return 1 === preg_match( '/^(bi|bi-[a-z0-9-]+)$/i', $class );
        }

        /**
         * Checks whether the menu item has child items.
         *
         * @param stdClass|null $args wp_nav_menu() arguments.
         * @return bool
         */
        private function item_has_children( $args ) {

            return is_object( $args ) && ! empty( $args->has_children );
        }

        /**
         * Checks whether this item should trigger a Bootstrap dropdown.
         *
         * @param stdClass|null $args  wp_nav_menu() arguments.
         * @param int           $depth Menu depth.
         * @return bool
         */
        private function is_dropdown_parent( $args, $depth ) {

            if( 0 !== $depth || ! $this->item_has_children( $args ) ) {
                return false;
            }

            if( ! is_object( $args ) || ! isset( $args->depth ) ) {
                return true;
            }

            return 0 === (int) $args->depth || (int) $args->depth > 1;
        }

        /**
         * Checks whether this item represents the current page/context.
         *
         * @param array $classes Menu item classes.
         * @return bool
         */
        private function is_current_item( $classes ) {

            $current_classes = [
                'current-menu-item',
                'current-menu-parent',
                'current-menu-ancestor',
            ];

            return (bool) array_intersect( $current_classes, $classes );
        }

        /**
         * Builds link attributes for regular nav links and dropdown triggers.
         *
         * @param WP_Post       $item        Menu item.
         * @param int           $depth       Menu depth.
         * @param stdClass|null $args        wp_nav_menu() arguments.
         * @param bool          $is_dropdown Whether this item is a dropdown trigger.
         * @return array<string,string>
         */
        private function build_link_attributes( $item, $depth, $args, $is_dropdown ) {

            $atts = [
                'title'  => empty( $item->attr_title ) ? strip_tags( $item->title ) : $item->attr_title,
                'target' => empty( $item->target ) ? '' : $item->target,
                'rel'    => empty( $item->xfn ) ? '' : $item->xfn,
                'href'   => empty( $item->url ) ? '#' : $item->url,
                'class'  => $depth > 0 ? 'dropdown-item' : 'nav-link',
            ];

            if( $this->is_current_item( (array) $item->classes ) ) {
                $atts['aria-current'] = 'page';
            }

            if( $is_dropdown ) {

                $atts['href']           = '#';
                $atts['class']          = 'nav-link dropdown-toggle';
                $atts['id']             = 'menu-item-dropdown-' . $item->ID;
                $atts['role']           = 'button';
                $atts['data-bs-toggle'] = 'dropdown';
                $atts['aria-expanded']  = 'false';
            }

            return $atts;
        }

        /**
         * Applies Bootstrap link modifier behavior to link attributes.
         *
         * @param array $atts                  Link attributes.
         * @param array $link_modifier_classes Link modifier classes.
         * @return array
         */
        private function apply_link_modifiers( $atts, $link_modifier_classes ) {

            foreach( $link_modifier_classes as $class ) {

                if( 'visually-hidden' === $class ) {
                    continue;
                }

                if( in_array( $class, [ 'dropdown-header', 'dropdown-divider', 'dropdown-item-text' ], true ) ) {
                    $atts['class'] = $class;
                    unset( $atts['href'], $atts['target'], $atts['rel'], $atts['title'], $atts['aria-current'] );
                    continue;
                }

                $atts['class'] = trim( $atts['class'] . ' ' . $class );

                if( 'disabled' === $class ) {
                    $atts['href']          = '#';
                    $atts['aria-disabled'] = 'true';
                    $atts['tabindex']      = '-1';
                    unset( $atts['target'] );
                }
            }

            return $atts;
        }

        /**
         * Builds the menu item title, including optional icon markup.
         *
         * @param WP_Post       $item                  Menu item.
         * @param stdClass|null $args                  wp_nav_menu() arguments.
         * @param int           $depth                 Menu depth.
         * @param array         $icon_classes          Icon classes.
         * @param array         $link_modifier_classes Link modifier classes.
         * @return string
         */
        private function build_item_title( $item, $args, $depth, $icon_classes, $link_modifier_classes ) {

            $title = apply_filters( 'the_title', $item->title, $item->ID );
            $title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

            if( ! empty( $icon_classes ) ) {
                $title = '<i class="' . esc_attr( implode( ' ', $icon_classes ) ) . '" aria-hidden="true"></i> ' . $title;
            }

            if( $this->has_screen_reader_modifier( $link_modifier_classes ) ) {
                $title = '<span class="visually-hidden">' . $title . '</span>';
            }

            return $title;
        }

        /**
         * Checks whether an item title should be visually hidden.
         *
         * @param array $link_modifier_classes Link modifier classes.
         * @return bool
         */
        private function has_screen_reader_modifier( $link_modifier_classes ) {

            return in_array( 'visually-hidden', $link_modifier_classes, true );
        }

        /**
         * Returns the first special dropdown item type for the link modifiers.
         *
         * @param array $link_modifier_classes Link modifier classes.
         * @return string
         */
        private function get_link_modifier_type( $link_modifier_classes ) {

            foreach( [ 'dropdown-divider', 'dropdown-header', 'dropdown-item-text' ] as $type ) {

                if( in_array( $type, $link_modifier_classes, true ) ) {
                    return $type;
                }
            }

            return '';
        }

        /**
         * Builds the final item output for a standard link or dropdown special item.
         *
         * @param string        $title Menu item title HTML.
         * @param array         $atts  Link attributes.
         * @param string        $type  Link modifier type.
         * @param stdClass|null $args  wp_nav_menu() arguments.
         * @return string
         */
        private function build_item_output( $title, $atts, $type, $args ) {

            $before      = is_object( $args ) && isset( $args->before ) ? $args->before : '';
            $after       = is_object( $args ) && isset( $args->after ) ? $args->after : '';
            $link_before = is_object( $args ) && isset( $args->link_before ) ? $args->link_before : '';
            $link_after  = is_object( $args ) && isset( $args->link_after ) ? $args->link_after : '';
            $content     = $link_before . $title . $link_after;

            if( 'dropdown-divider' === $type ) {
                return $before . '<hr class="dropdown-divider">' . $after;
            }

            if( 'dropdown-header' === $type ) {
                return $before . '<h6' . $this->build_attributes( $atts ) . '>' . $content . '</h6>' . $after;
            }

            if( 'dropdown-item-text' === $type ) {
                return $before . '<span' . $this->build_attributes( $atts ) . '>' . $content . '</span>' . $after;
            }

            return $before . '<a' . $this->build_attributes( $atts ) . '>' . $content . '</a>' . $after;
        }

        /**
         * Builds escaped HTML attributes.
         *
         * @param array $atts Attributes keyed by name.
         * @return string
         */
        private function build_attributes( $atts ) {

            return self::static_build_attributes( $atts );
        }

        /**
         * Builds escaped HTML attributes from a static context.
         *
         * @param array $atts Attributes keyed by name.
         * @return string
         */
        private static function static_build_attributes( $atts ) {

            $attributes = '';

            foreach( $atts as $name => $value ) {
                if( null === $value || false === $value || '' === $value ) {
                    continue;
                }

                $value = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . esc_attr( $name ) . '="' . $value . '"';
            }

            return $attributes;
        }
    }
}
