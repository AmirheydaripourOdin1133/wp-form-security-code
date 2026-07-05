<?php
/**
 * Ajax captcha handlers.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Ajax;

use FormSecurityCode\Services\CaptchaService;
use FormSecurityCode\Services\RateLimiter;

defined( 'ABSPATH' ) || exit;

/**
 * Class CaptchaHandler
 */
class CaptchaHandler {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'wp_ajax_fsc_captcha_refresh', array( $this, 'refresh' ) );
		add_action( 'wp_ajax_nopriv_fsc_captcha_refresh', array( $this, 'refresh' ) );
		add_action( 'wp_ajax_fsc_captcha_image', array( $this, 'image' ) );
		add_action( 'wp_ajax_nopriv_fsc_captcha_image', array( $this, 'image' ) );
	}

	/**
	 * Refresh captcha token.
	 */
	public function refresh(): void {
		check_ajax_referer( 'fsc_frontend', 'nonce' );

		$limiter = new RateLimiter();

		if ( ! $limiter->is_allowed( 'refresh' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً چند دقیقه بعد تلاش کنید.', 'wp-form-security-code' ) ),
				429
			);
		}

		$limiter->hit( 'refresh' );

		$service = new CaptchaService();
		$captcha = $service->create();

		wp_send_json_success(
			array(
				'token'     => $captcha['token'],
				'image_url' => self::image_url( $captcha['token'] ),
			)
		);
	}

	/**
	 * Output captcha image.
	 */
	public function image(): void {
		$token = isset( $_GET['token'] ) ? sanitize_text_field( wp_unslash( $_GET['token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( '' === $token ) {
			status_header( 400 );
			exit;
		}

		$service = new CaptchaService();
		$code    = $service->get_code( $token );

		if ( null === $code ) {
			status_header( 404 );
			exit;
		}

		$service->output_image( $code );
	}

	/**
	 * Build captcha image URL.
	 *
	 * @param string $token Token.
	 */
	public static function image_url( string $token ): string {
		return add_query_arg(
			array(
				'action' => 'fsc_captcha_image',
				'token'  => $token,
				'_t'     => time(),
			),
			admin_url( 'admin-ajax.php' )
		);
	}
}
