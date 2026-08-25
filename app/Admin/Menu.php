<?php
/**
 * Admin menu and settings page.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class Menu
 */
class Menu {

	public const PAGE_SLUG = 'wp-form-security-code';

	/**
	 * Whether hooks were already registered (guard against double load).
	 *
	 * @var bool
	 */
	private static bool $registered = false;

	/**
	 * Register hooks.
	 */
	public function register(): void {
		if ( self::$registered ) {
			return;
		}

		self::$registered = true;

		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( FSC_PLUGIN_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Add settings page under Settings.
	 */
	public function add_menu(): void {
		add_options_page(
			__( 'کد امنیتی فرم‌ها', 'wp-form-security-code' ),
			__( 'کد امنیتی فرم‌ها', 'wp-form-security-code' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Register settings API.
	 */
	public function register_settings(): void {
		register_setting(
			'fsc_settings_group',
			FSC_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
			)
		);
	}

	/**
	 * Enqueue admin assets on settings page only.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue( string $hook ): void {
		if ( 'settings_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'fsc-admin',
			FSC_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			FSC_VERSION
		);
	}

	/**
	 * Plugin list action links.
	 *
	 * @param array<int, string> $links Existing links.
	 * @return array<int, string>
	 */
	public function action_links( array $links ): array {
		$url = admin_url( 'options-general.php?page=' . self::PAGE_SLUG );

		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( $url ),
				esc_html__( 'تنظیمات', 'wp-form-security-code' )
			)
		);

		return $links;
	}

	/**
	 * Render settings page.
	 */
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = Settings::all();
		$gd_ok    = function_exists( 'imagecreatetruecolor' );

		include FSC_PLUGIN_DIR . 'templates/admin/settings.php';
	}
}
