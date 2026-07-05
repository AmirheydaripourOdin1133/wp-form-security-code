<?php
/**
 * Plugin settings storage.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class Settings
 */
class Settings {

	/**
	 * Default settings.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			'enable_login'    => 1,
			'enable_comments' => 1,
			'enable_cf7'      => 1,
			'skip_logged_in'  => 1,
		);
	}

	/**
	 * Get all settings merged with defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function all(): array {
		$stored = get_option( FSC_OPTION_KEY, array() );

		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return wp_parse_args( $stored, self::defaults() );
	}

	/**
	 * Get a single setting.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	public static function get( string $key, $default = null ) {
		$all = self::all();

		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}

		return $default;
	}

	/**
	 * Whether a feature is enabled.
	 *
	 * @param string $key Setting key.
	 */
	public static function is_enabled( string $key ): bool {
		return (int) self::get( $key, 0 ) === 1;
	}

	/**
	 * Whether captcha should be skipped for current logged-in user (comments only).
	 */
	public static function should_skip_logged_in(): bool {
		return self::is_enabled( 'skip_logged_in' ) && is_user_logged_in();
	}

	/**
	 * Sanitize settings array from admin form.
	 *
	 * @param mixed $input Raw input.
	 * @return array<string, int>
	 */
	public static function sanitize( $input ): array {
		if ( ! is_array( $input ) ) {
			$input = array();
		}

		$keys = array_keys( self::defaults() );
		$out  = array();

		foreach ( $keys as $key ) {
			$out[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
		}

		return $out;
	}
}
