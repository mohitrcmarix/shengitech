<?php
/**
 * Custom Walker for Primary Navigation Menu
 *
 * @package SHEngitech
 */

class SHEngitech_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$indent = '';
			$newline = '';
		} else {
			$indent = str_repeat( "\t", $depth );
			$newline = "\n";
		}

		if ( 0 === $depth ) {
			$output .= $newline . $indent . '<div class="dropdown-content">' . $newline;
		} else {
			$output .= $newline . $indent . '<div class="sub-dropdown">' . $newline;
		}
	}

	/**
	 * Ends the list of after the elements are added.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$indent = '';
			$newline = '';
		} else {
			$indent = str_repeat( "\t", $depth );
			$newline = "\n";
		}

		$output .= $indent . '</div>' . $newline;
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$indent = '';
			$newline = '';
		} else {
			$indent = str_repeat( "\t", $depth + 2 );
			$newline = "\n";
		}

		$indent = apply_filters( 'nav_menu_item_indent', $indent, $depth, $args );

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;

		// Check if item has children.
		$has_children = in_array( 'menu-item-has-children', $classes, true );

		if ( $has_children ) {
			if ( 0 === $depth ) {
				$output .= $indent . '<div class="dropdown" aria-haspopup="true">' . $newline;
			} else {
				$output .= $indent . '<div class="dropdown-item">' . $newline;
			}
		}

		/**
		 * Filters the ID applied to a menu item's list item element.
		 *
		 * @since 3.0.1
		 *
		 * @param string   $menu_id The ID that is applied to the menu item's `<li>` element.
		 * @param WP_Post  $item    The current menu item.
		 * @param stdClass $args    An object of wp_nav_menu() arguments.
		 * @param int      $depth   Depth of menu item. Used for padding.
		 */
		$menu_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id      = $menu_id ? ' id="' . esc_attr( $menu_id ) . '"' : '';

		$output .= $indent . '<a' . $id;

		if ( ! empty( $item->url ) ) {
			$output .= ' href="' . esc_attr( $item->url ) . '"';
		}

		$class_names = ' class="';
		$class_names .= esc_attr( implode( ' ', apply_filters( 'nav_menu_item_class', array_filter( $classes ), $item, $args, $depth ) ) );

		// Add specific classes for different menu levels.
		if ( $has_children ) {
			if ( 0 === $depth ) {
				$class_names .= ' dropbtn';
			} else {
				$class_names .= ' submenu-link';
			}
		}

		// Add 'active' class for current item.
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$class_names .= ' active';
		}

		$class_names .= '"';

		$output .= $class_names;

		// Add aria attributes for menu items with children.
		if ( $has_children ) {
			$output .= ' aria-haspopup="true" aria-expanded="false"';
		}

		/**
		 * Filters the ID applied to a menu item's anchor element.
		 *
		 * @since 3.6.0
		 * @since 4.1.0 The `$depth` parameter was added.
		 *
		 * @param string   $atts      The HTML attributes applied to the menu item's `<a>` element.
		 * @param WP_Post  $item      The current menu item.
		 * @param stdClass $args      An object of wp_nav_menu() arguments.
		 * @param int      $depth     Depth of menu item. Used for padding.
		 */
		$atts = apply_filters( 'nav_menu_link_attributes', array(), $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value      = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );

		/**
		 * Filters a menu item's starting output.
		 *
		 * The text of the title is not passed with _doing_it_wrong notices
		 * for backwards compatibility reasons.
		 *
		 * @since 3.0.0
		 *
		 * @param string   $item_output The item's starting HTML output.
		 * @param WP_Post  $item        Menu item data object.
		 * @param int      $depth       Depth of menu item. Used for padding.
		 * @param stdClass $args        An object of wp_nav_menu() arguments.
		 */
		$output .= '>' . apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth ) . '</a>';

		// Add dropdown icon for items with children.
		if ( $has_children ) {
			if ( 0 === $depth ) {
				$output .= $newline . $indent . '<picture class="sub-nav-icon">' . $newline;
				$output .= $indent . "\t" . '<svg width="16" height="8" viewBox="0 0 16 8" fill="none" xmlns="http://www.w3.org/2000/svg">' . $newline;
				$output .= $indent . "\t\t" . '<path fill-rule="evenodd" clip-rule="evenodd" d="M0.180571 0.26192C0.450138 -0.0525743 0.923613 -0.0889955 1.23811 0.180571L7.75001 5.76221L14.2619 0.180572C14.5764 -0.0889949 15.0499 -0.0525737 15.3195 0.261921C15.589 0.576415 15.5526 1.04989 15.2381 1.31946L8.23811 7.31946C7.95724 7.5602 7.54279 7.5602 7.26192 7.31946L0.26192 1.31946C-0.0525743 1.04989 -0.0889955 0.576414 0.180571 0.26192Z" fill="black" />' . $newline;
				$output .= $indent . "\t" . '</svg>' . $newline;
				$output .= $indent . '</picture>' . $newline;
			} else {
				$output .= $newline . $indent . '<picture class="drop-icon"><img src="' . esc_url( get_stylesheet_directory_uri() ) . '/assets/images/down-arrow.svg" alt="down" height="8" width="16"></picture>' . $newline;
			}
		}

		$output .= $newline;
	}

	/**
	 * Ends the element output, if anything needs to be done.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   The current item.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$newline = '';
		} else {
			$newline = "\n";
		}

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );

		if ( $has_children ) {
			if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
				$indent = '';
			} else {
				$indent = str_repeat( "\t", $depth + 2 );
			}
			$output .= $indent . '</div>' . $newline;
		}
	}
}

/**
 * Custom Walker for Footer Navigation Menu
 *
 * @package SHEngitech
 */
class SHEngitech_Footer_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		// Don't output anything for nested levels in footer menu (depth 1+)
		return;
	}

	/**
	 * Ends the list of after the elements are added.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		// Don't output anything for nested levels in footer menu (depth 1+)
		return;
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$indent = '';
			$newline = '';
		} else {
			$indent = str_repeat( "\t", $depth + 3 );
			$newline = "\n";
		}

		$indent = apply_filters( 'nav_menu_item_indent', $indent, $depth, $args );

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;

		// Only render items at depth 0 for footer menus
		if ( $depth > 0 ) {
			return;
		}

		$output .= $indent . '<li class="f-menu-item">' . $newline;

		/**
		 * Filters the ID applied to a menu item's list item element.
		 *
		 * @since 3.0.1
		 *
		 * @param string   $menu_id The ID that is applied to the menu item's `<li>` element.
		 * @param WP_Post  $item    The current menu item.
		 * @param stdClass $args    An object of wp_nav_menu() arguments.
		 * @param int      $depth   Depth of menu item. Used for padding.
		 */
		$menu_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id      = $menu_id ? ' id="' . esc_attr( $menu_id ) . '"' : '';

		$output .= $indent . "\t" . '<a' . $id;

		if ( ! empty( $item->url ) ) {
			$output .= ' href="' . esc_attr( $item->url ) . '"';
		}

		$class_names = 'f-menu-link';

		/**
		 * Filters the CSS classes applied to a menu item's anchor element.
		 *
		 * @since 3.0.0
		 * @since 4.1.0 The `$depth` parameter was added.
		 *
		 * @param string   $class_names The CSS classes that are applied to the menu item's `<a>` element.
		 * @param WP_Post  $item        The current menu item.
		 * @param stdClass $args        An object of wp_nav_menu() arguments.
		 * @param int      $depth       Depth of menu item. Used for padding.
		 */
		$class_names = apply_filters( 'nav_menu_link_class', $class_names, $item, $args, $depth );

		$output .= ' class="' . esc_attr( $class_names ) . '"';

		/**
		 * Filters the ID applied to a menu item's anchor element.
		 *
		 * @since 3.6.0
		 * @since 4.1.0 The `$depth` parameter was added.
		 *
		 * @param string   $atts      The HTML attributes applied to the menu item's `<a>` element.
		 * @param WP_Post  $item      The current menu item.
		 * @param stdClass $args      An object of wp_nav_menu() arguments.
		 * @param int      $depth     Depth of menu item. Used for padding.
		 */
		$atts = apply_filters( 'nav_menu_link_attributes', array(), $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value      = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );

		/**
		 * Filters a menu item's starting output.
		 *
		 * @since 3.0.0
		 *
		 * @param string   $item_output The item's starting HTML output.
		 * @param WP_Post  $item        Menu item data object.
		 * @param int      $depth       Depth of menu item. Used for padding.
		 * @param stdClass $args        An object of wp_nav_menu() arguments.
		 */
		$output .= '>' . apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth ) . '</a>' . $newline;
	}

	/**
	 * Ends the element output, if anything needs to be done.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   The current item.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		// Only close items at depth 0 for footer menus
		if ( $depth > 0 ) {
			return;
		}

		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$indent = '';
			$newline = '';
		} else {
			$indent = str_repeat( "\t", $depth + 3 );
			$newline = "\n";
		}

		$output .= $indent . '</li>' . $newline;
	}
}
