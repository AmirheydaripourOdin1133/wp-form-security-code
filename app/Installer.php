<?php
/**
 * Activation / deactivation.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode;

use FormSecurityCode\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Class Installer
 */
class Installer {

	/**
	 * Plugin activation.
	 */
	public static function activate(): void {
		if ( false === get_option( FSC_OPTION_KEY, false ) ) {
			add_option( FSC_OPTION_KEY, Settings::defaults() );
		}
	}

	/**
	 * Plugin deactivation.
	 */
	public static function deactivate(): void {
		// Intentionally keep settings for reactivation.
	}
}
