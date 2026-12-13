<?php
/**
 * Module appearance per theme and per page template.
 *
 * A module that supports it describes its areas (places whose appearance can be set on its own) in
 * ShopGlut_Module::presentation(). Settings are applied in this order, each layer storing only what it
 * changes:
 *
 *   module settings (the store)  →  store theme (all pages)  →  page template (a builder layout)
 *
 * Storage:
 *   Theme    option shopglut_theme = array( v, id, name, modules => array( module => array( area => values ) ) ).
 *   Template layout settings['modules'][ module ] = array( v => 1, area => values ).
 *
 * "values" may hold state (on | off; missing = inherit) and the fields the module allows. Every value is
 * checked against the module's own field list when it is saved and again when it is read.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Presentation class.
 */
class ShopGlut_Presentation {

	/** Option of the store theme layer. */
	const THEME = 'shopglut_theme';

	/**
	 * Resolved values of this request.
	 *
	 * @var array
	 */
	private static $cache = array();

	/**
	 * Whether themes and templates may change modules. The filter is a switch back to store settings only.
	 *
	 * @return bool
	 */
	public static function enabled() {
		/**
		 * Whether theme and template settings of modules are used.
		 *
		 * @param bool $enabled Default true.
		 */
		return (bool) apply_filters( 'shopglut_presentation_enabled', true );
	}

	/**
	 * What a module supports.
	 *
	 * @param string $module Module ID.
	 * @return array areas and page_types; empty when the module supports nothing.
	 */
	public static function definition( $module ) {
		$object = ShopGlut_Modules::instance()->get( $module );
		$def    = $object ? $object->presentation() : array();
		return ( is_array( $def ) && ! empty( $def['areas'] ) ) ? $def : array();
	}

	/**
	 * Modules with areas.
	 *
	 * @return array module ID => definition.
	 */
	public static function modules() {
		$out = array();
		foreach ( array_keys( ShopGlut_Modules::instance()->all() ) as $id ) {
			$def = self::definition( $id );
			if ( $def ) {
				$out[ $id ] = $def;
			}
		}
		return $out;
	}

	/**
	 * Areas a layout of a builder module can set, for every module that supports it.
	 *
	 * @param string $owner Builder module (product-page, shop-archive, cart-page).
	 * @return array module ID => area IDs.
	 */
	public static function owned_areas( $owner ) {
		$out = array();
		foreach ( self::modules() as $id => $def ) {
			foreach ( $def['areas'] as $area => $info ) {
				if ( in_array( $owner, (array) ( $info['owners'] ?? array() ), true ) ) {
					$out[ $id ][] = $area;
				}
			}
		}
		return $out;
	}

	/**
	 * Keep only the allowed values of one area.
	 *
	 * @param array $info   Area definition.
	 * @param mixed $values Raw values.
	 * @return array Only the values that change something.
	 */
	public static function sanitize_area( $info, $values ) {
		$clean = array();
		if ( ! is_array( $values ) ) {
			return $clean;
		}
		foreach ( (array) $info['fields'] as $key => $field ) {
			if ( ! isset( $values[ $key ] ) || ! is_scalar( $values[ $key ] ) ) {
				continue;
			}
			$value = (string) $values[ $key ];
			switch ( $field['type'] ) {
				case 'state':
					$value = in_array( $value, array( 'on', 'off' ), true ) ? $value : '';
					break;
				case 'select':
					$value = array_key_exists( $value, (array) $field['options'] ) ? $value : '';
					break;
				case 'color':
					$value = preg_match( '/^(#[0-9a-fA-F]{3,8}|rgba?\([0-9.,\s%]+\)|transparent)$/', $value ) ? $value : '';
					break;
				default:
					$value = sanitize_text_field( $value );
					$value = function_exists( 'mb_substr' ) ? mb_substr( $value, 0, 120 ) : substr( $value, 0, 120 );
			}
			if ( '' !== $value ) {
				$clean[ $key ] = $value;
			}
		}
		return $clean;
	}

	/**
	 * The store theme layer.
	 *
	 * @return array v, id, name, modules.
	 */
	public static function theme() {
		$theme = get_option( self::THEME );
		$theme = is_array( $theme ) ? $theme : array();
		return array(
			'v'       => 1,
			'id'      => isset( $theme['id'] ) ? sanitize_key( $theme['id'] ) : '',
			'name'    => isset( $theme['name'] ) ? sanitize_text_field( $theme['name'] ) : '',
			'modules' => isset( $theme['modules'] ) && is_array( $theme['modules'] ) ? $theme['modules'] : array(),
		);
	}

	/**
	 * Theme state of an area, readable while plugins load (no module definitions or translations needed).
	 *
	 * @param string $module Module ID.
	 * @param string $area   Area.
	 * @return string on | off | '' (inherit).
	 */
	public static function theme_state( $module, $area ) {
		$value = self::theme_raw( $module, $area, 'state' );
		return ( self::enabled() && in_array( $value, array( 'on', 'off' ), true ) ) ? $value : '';
	}

	/**
	 * One stored theme value, unchecked: the caller compares it with the values it allows.
	 *
	 * @param string $module Module ID.
	 * @param string $area   Area.
	 * @param string $key    Key.
	 * @return string
	 */
	public static function theme_raw( $module, $area, $key ) {
		$theme = self::theme();
		$value = $theme['modules'][ $module ][ $area ][ $key ] ?? '';
		return is_scalar( $value ) ? (string) $value : '';
	}

	/**
	 * What one layout stores for a module.
	 *
	 * @param array  $layout Layout row.
	 * @param string $module Module ID.
	 * @return array area => values.
	 */
	public static function layout_values( $layout, $module ) {
		$values = $layout['settings']['modules'][ $module ] ?? null;
		return is_array( $values ) ? $values : array();
	}

	/**
	 * The layout of the current page that may set an area.
	 *
	 * @param array $info Area definition.
	 * @return array|null
	 */
	public static function current_layout( $info ) {
		foreach ( (array) ( $info['owners'] ?? array() ) as $owner ) {
			$builder = ShopGlut_Modules::instance()->get( $owner );
			if ( $builder && shopglut_module_enabled( $owner ) ) {
				$layout = $builder->current_layout();
				if ( $layout ) {
					return $layout;
				}
			}
		}
		return null;
	}

	/**
	 * Values of the layers, merged.
	 *
	 * @param string     $module Module ID.
	 * @param string     $area   Area.
	 * @param array|null $layout Layout that applies, or null for the theme only.
	 * @return array values (only what differs from the store settings) and from (key => theme | template).
	 */
	public static function merge( $module, $area, $layout = null ) {
		$out = array(
			'values' => array(),
			'from'   => array(),
		);
		$def = self::definition( $module );
		if ( ! $def || ! isset( $def['areas'][ $area ] ) ) {
			return $out;
		}
		$info   = $def['areas'][ $area ];
		$theme  = self::theme();
		$stored = isset( $theme['modules'][ $module ] ) && is_array( $theme['modules'][ $module ] ) ? $theme['modules'][ $module ] : array();
		$layers = array();
		if ( ! empty( $info['fallback'] ) ) {
			$layers[] = array( 'theme', $stored[ $info['fallback'] ] ?? array() );
		}
		$layers[] = array( 'theme', $stored[ $area ] ?? array() );
		if ( $layout ) {
			$values   = self::layout_values( $layout, $module );
			$layers[] = array( 'template', $values[ $area ] ?? array() );
		}
		foreach ( $layers as $layer ) {
			foreach ( self::sanitize_area( $info, $layer[1] ) as $key => $value ) {
				$out['values'][ $key ] = $value;
				$out['from'][ $key ]   = $layer[0];
			}
		}
		return $out;
	}

	/**
	 * What applies to an area on the current page.
	 *
	 * @param string $module Module ID.
	 * @param string $area   Area.
	 * @return array Values that differ from the store settings (empty: use the store settings).
	 */
	public static function get( $module, $area ) {
		if ( ! self::enabled() ) {
			return array();
		}
		$def = self::definition( $module );
		if ( ! $def || ! isset( $def['areas'][ $area ] ) ) {
			return array();
		}
		// Before the main query is ready the page is unknown: use the theme and do not remember it.
		$ready  = did_action( 'wp' ) > 0;
		$layout = $ready ? self::current_layout( $def['areas'][ $area ] ) : null;
		$key    = $module . '|' . $area . '|' . ( $layout ? (int) $layout['id'] : 0 );
		if ( $ready && isset( self::$cache[ $key ] ) ) {
			return self::$cache[ $key ];
		}
		$merged = self::merge( $module, $area, $layout );
		/**
		 * Theme and template values of a module area on the current page.
		 *
		 * @param array      $values Values that differ from the store settings.
		 * @param string     $module Module ID.
		 * @param string     $area   Area.
		 * @param array|null $layout Layout that applies.
		 */
		$values = (array) apply_filters( 'shopglut_presentation', $merged['values'], $module, $area, $layout );
		if ( $ready ) {
			self::$cache[ $key ] = $values;
		}
		return $values;
	}

	/**
	 * Replace the values of the given areas.
	 *
	 * @param array  $current Stored module values (area => values).
	 * @param array  $def     Module definition.
	 * @param array  $changes area => raw values; an empty array resets the area.
	 * @param array  $allowed Areas that may change.
	 * @return array
	 */
	private static function apply_changes( $current, $def, $changes, $allowed ) {
		foreach ( $allowed as $area ) {
			if ( ! array_key_exists( $area, $changes ) || ! isset( $def['areas'][ $area ] ) ) {
				continue;
			}
			$clean = self::sanitize_area( $def['areas'][ $area ], $changes[ $area ] );
			if ( $clean ) {
				$current[ $area ] = $clean;
			} else {
				unset( $current[ $area ] );
			}
		}
		return $current;
	}

	/**
	 * Save theme values. Areas that are not in $changes stay as they are.
	 *
	 * @param array      $changes module => area => values.
	 * @param array|null $design  array( id, name ) of the design the values were chosen with, or null to keep it.
	 * @return array What undoes this save: changes and design.
	 */
	public static function save_theme( $changes, $design = null ) {
		$theme = self::theme();
		$undo  = array(
			'changes' => array(),
			'design'  => array(
				'id'   => $theme['id'],
				'name' => $theme['name'],
			),
		);
		foreach ( (array) $changes as $module => $areas ) {
			$def = self::definition( $module );
			if ( ! $def || ! is_array( $areas ) ) {
				continue;
			}
			$current = isset( $theme['modules'][ $module ] ) && is_array( $theme['modules'][ $module ] ) ? $theme['modules'][ $module ] : array();
			foreach ( array_keys( $areas ) as $area ) {
				$undo['changes'][ $module ][ $area ] = (object) ( $current[ $area ] ?? array() );
			}
			$current = self::apply_changes( $current, $def, $areas, array_keys( $def['areas'] ) );
			if ( $current ) {
				$theme['modules'][ $module ] = $current;
			} else {
				unset( $theme['modules'][ $module ] );
			}
		}
		if ( is_array( $design ) ) {
			$theme['id']   = sanitize_key( $design['id'] ?? '' );
			$theme['name'] = sanitize_text_field( $design['name'] ?? '' );
		}
		if ( ! $theme['modules'] ) {
			$theme['id']   = '';
			$theme['name'] = '';
		}
		update_option( self::THEME, $theme );
		self::$cache = array();
		return $undo;
	}

	/**
	 * Save the values of a page template.
	 *
	 * @param array $layout  Layout row.
	 * @param array $changes module => area => values.
	 * @return array What undoes this save: changes.
	 */
	public static function save_layout( $layout, $changes ) {
		$settings = (array) $layout['settings'];
		$owned    = self::owned_areas( $layout['module'] );
		$undo     = array( 'changes' => array() );
		foreach ( (array) $changes as $module => $areas ) {
			if ( ! isset( $owned[ $module ] ) || ! is_array( $areas ) ) {
				continue;
			}
			$def     = self::definition( $module );
			$current = self::layout_values( $layout, $module );
			unset( $current['v'] );
			foreach ( array_keys( $areas ) as $area ) {
				$undo['changes'][ $module ][ $area ] = (object) ( $current[ $area ] ?? array() );
			}
			$current = self::apply_changes( $current, $def, $areas, $owned[ $module ] );
			// Kept even when empty: it marks that options of older versions no longer apply.
			$settings['modules'][ $module ] = array_merge( array( 'v' => 1 ), $current );
		}
		ShopGlut_Layouts::update( $layout['id'], array( 'settings' => $settings ) );
		self::$cache = array();
		return $undo;
	}

	/**
	 * Names of the modules a layout changes.
	 *
	 * @param array $layout Layout row.
	 * @return string[] Module titles.
	 */
	public static function changed_by_layout( $layout ) {
		$titles = array();
		foreach ( array_keys( self::owned_areas( $layout['module'] ) ) as $module ) {
			$values = self::layout_values( $layout, $module );
			unset( $values['v'] );
			if ( array_filter( $values ) ) {
				$info     = ShopGlut_Modules::instance()->get( $module )->get_info();
				$titles[] = $info['title'];
			}
		}
		return $titles;
	}
}
