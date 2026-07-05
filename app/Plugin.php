<?php
/**
 * Main plugin bootstrap.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode;

use FormSecurityCode\Admin\Menu;
use FormSecurityCode\Ajax\CaptchaHandler;
use FormSecurityCode\Ajax\CommentHandler;
use FormSecurityCode\Frontend\Assets;
use FormSecurityCode\Integrations\CommentForm;
use FormSecurityCode\Integrations\ContactForm7;
use FormSecurityCode\Integrations\LoginForm;

defined( 'ABSPATH' ) || exit;

/**
 * Class Plugin
 */
final class Plugin {

	/**
	 * Instance.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Get singleton.
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Initialize hooks.
	 */
	public function init(): void {
		load_plugin_textdomain(
			'wp-form-security-code',
			false,
			dirname( plugin_basename( FSC_PLUGIN_FILE ) ) . '/languages'
		);

		( new Menu() )->register();
		( new CaptchaHandler() )->register();
		( new CommentHandler() )->register();

		add_action( 'wp_enqueue_scripts', array( Assets::class, 'register' ) );
		add_action( 'login_enqueue_scripts', array( Assets::class, 'register' ) );

		// Integrations boot after plugins_loaded so third-party plugins are available.
		add_action( 'init', array( $this, 'register_integrations' ), 20 );
	}

	/**
	 * Register form integrations.
	 */
	public function register_integrations(): void {
		( new LoginForm() )->register();
		( new CommentForm() )->register();
		( new ContactForm7() )->register();
	}
}
