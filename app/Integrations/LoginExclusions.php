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
		return self::is_native_wp_login_screen();
	}

	/**
	 * Whether captcha validation should be skipped for this auth attempt.
	 */
	public static function should_skip_validation(): bool {
		// Frontend / modal logins (wp_login_form) — not our wp-login.php integration.
		return ! self::is_native_wp_login_screen();
	}

	/**
	 * Native WordPress login screen only.
	 */
	public static function is_native_wp_login_screen(): bool {
		global $pagenow;

		return isset( $pagenow ) && 'wp-login.php' === $pagenow;
	}

}
