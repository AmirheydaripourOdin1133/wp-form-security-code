<?php
/**
 * Frontend assets.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Class Assets
 */
class Assets {

	/**
	 * Whether assets were registered.
	 *
	 * @var bool
	 */
	private static bool $registered = false;

	/**
	 * Whether assets were enqueued.
	 *
	 * @var bool
	 */
	private static bool $enqueued = false;

	/**
	 * Register assets (once).
	 */
	public static function register(): void {
		if ( self::$registered ) {
			return;
		}

		self::$registered = true;

		wp_register_style(
			'fsc-frontend',
			FSC_PLUGIN_URL . 'assets/css/frontend.min.css',
			array(),
			FSC_VERSION
		);

		wp_register_script(
			'fsc-frontend',
			FSC_PLUGIN_URL . 'assets/js/frontend.js',
			array(),
			FSC_VERSION,
			true
		);

		wp_localize_script(
			'fsc-frontend',
			'fscCaptcha',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'fsc_frontend' ),
				'i18n'    => array(
					'captchaRequired' => __( 'لطفاً کد امنیتی را وارد کنید.', 'wp-form-security-code' ),
					'genericError'    => __( 'خطایی رخ داد. لطفاً دوباره تلاش کنید.', 'wp-form-security-code' ),
					'rateLimited'     => __( 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً چند دقیقه بعد تلاش کنید.', 'wp-form-security-code' ),
				),
			)
		);
	}

	/**
	 * Enqueue assets (once per request).
	 */
	public static function enqueue(): void {
		self::register();

		if ( self::$enqueued ) {
			return;
		}

		self::$enqueued = true;

		wp_enqueue_style( 'fsc-frontend' );
		wp_enqueue_script( 'fsc-frontend' );
	}
}
