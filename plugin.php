<?php
/**
 * Plugin Name:       WP Form Security Code
 * Plugin URI:        https://github.com/AmirheydaripourOdin1133/wp-form-security-code
 * Description:       کد امنیتی سبک و سفارشی برای فرم ورود، دیدگاه نوشته‌ها و Contact Form 7
 * Version:           1.0.10
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Payam Ava - Heydaripour
 * Author URI:        https://payamava.net/
 * Text Domain:       wp-form-security-code
 * Domain Path:       /languages
 *
 * @package FormSecurityCode
 */

defined( 'ABSPATH' ) || exit;

define( 'FSC_VERSION', '1.0.10' );
define( 'FSC_PLUGIN_FILE', __FILE__ );
define( 'FSC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FSC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FSC_OPTION_KEY', 'fsc_settings' );

require_once FSC_PLUGIN_DIR . 'app/Autoloader.php';

FormSecurityCode\Autoloader::register();

register_activation_hook( __FILE__, array( FormSecurityCode\Installer::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( FormSecurityCode\Installer::class, 'deactivate' ) );

add_action(
	'plugins_loaded',
	static function (): void {
		FormSecurityCode\Plugin::instance()->init();
	}
);
