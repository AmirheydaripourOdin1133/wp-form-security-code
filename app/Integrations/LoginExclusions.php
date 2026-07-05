<?php
/**
 * Detect third-party login flows that must not use our captcha.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Integrations;

defined( 'ABSPATH' ) || exit;

/**
 * Class LoginExclusions
 */
class LoginExclusions {

	/**
	 * Whether captcha should render on the current login screen.
	 */
	public static function should_show_captcha(): bool {
		if ( ! self::is_native_wp_login_screen() ) {
			return false;
		}

		if ( self::is_digits_flow() ) {
			return false;
		}

		return true;
	}

	/**
	 * Whether captcha validation should be skipped for this auth attempt.
	 */
	public static function should_skip_validation(): bool {
		if ( self::is_digits_flow() ) {
			return true;
		}

		// Frontend / modal logins (wp_login_form) — not our wp-login.php integration.
		if ( ! self::is_native_wp_login_screen() ) {
			return true;
		}

		return false;
	}

	/**
	 * Whether Digits plugin is active.
	 */
	public static function is_digits_active(): bool {
		return defined( 'DIGITS_VERSION' )
			|| defined( 'DIGITS_PATH' )
			|| function_exists( 'digits_version' )
			|| function_exists( 'df_digits_form' )
			|| class_exists( 'Digits', false );
	}

	/**
	 * Whether the current request belongs to Digits login/register/OTP.
	 */
	public static function is_digits_flow(): bool {
		if ( ! self::is_digits_active() ) {
			return false;
		}

		if ( self::has_digits_request_markers() ) {
			return true;
		}

		// Digits modal / page URLs: ?login=true&type=login|register|...
		if ( isset( $_GET['login'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$login = sanitize_text_field( wp_unslash( $_GET['login'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( in_array( strtolower( $login ), array( '1', 'true', 'yes' ), true ) ) {
				return true;
			}
		}

		// Any frontend request while Digits is active (modal, shortcode, Elementor widget).
		if ( ! self::is_native_wp_login_screen() ) {
			return true;
		}

		return false;
	}

	/**
	 * Native WordPress login screen only.
	 */
	public static function is_native_wp_login_screen(): bool {
		global $pagenow;

		return isset( $pagenow ) && 'wp-login.php' === $pagenow;
	}

	/**
	 * Detect Digits POST/AJAX markers.
	 */
	private static function has_digits_request_markers(): bool {
		if ( wp_doing_ajax() ) {
			$action = '';
			if ( isset( $_REQUEST['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$action = strtolower( sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
			if ( str_contains( $action, 'digits' ) || str_contains( $action, 'digit_' ) ) {
				return true;
			}
		}

		$markers = array(
			'digits',
			'dig_nounce',
			'digits_phone',
			'digits_email',
			'digits_otp',
			'digits_code',
			'digits_login',
			'digits_register',
			'digits_form',
			'login_request',
			'dig_otp',
		);

		foreach ( $markers as $key ) {
			if ( ! empty( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return true;
			}
		}

		return false;
	}
}
