<?php
/**
 * Captcha request validation.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Services;

use FormSecurityCode\Helpers\PersianDigits;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Class Validator
 */
class Validator {

	/**
	 * Field names posted by forms.
	 */
	public const FIELD_CODE  = 'fsc_captcha';
	public const FIELD_TOKEN = 'fsc_captcha_token';

	/**
	 * Validate captcha from current request (POST).
	 *
	 * @return true|WP_Error
	 */
	public function validate_request() {
		$limiter = new RateLimiter();

		if ( ! $limiter->is_allowed( 'validate' ) ) {
			return new WP_Error(
				'fsc_rate_limited',
				__( 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً چند دقیقه بعد تلاش کنید.', 'wp-form-security-code' )
			);
		}

		$limiter->hit( 'validate' );

		$code  = $this->read_field( self::FIELD_CODE );
		$token = $this->read_field( self::FIELD_TOKEN );

		if ( '' === $code || '' === $token ) {
			return new WP_Error(
				'fsc_captcha_required',
				__( 'لطفاً کد امنیتی را وارد کنید.', 'wp-form-security-code' )
			);
		}

		$code = PersianDigits::to_ascii( $code );

		$service = new CaptchaService();
		if ( ! $service->validate( $token, $code ) ) {
			return new WP_Error(
				'fsc_captcha_invalid',
				__( 'کد امنیتی نادرست است.', 'wp-form-security-code' )
			);
		}

		return true;
	}

	/**
	 * Verify captcha from POST without consuming (comment Ajax pre-check).
	 *
	 * @return true|WP_Error
	 */
	public function verify_request() {
		$limiter = new RateLimiter();

		if ( ! $limiter->is_allowed( 'comment_check' ) ) {
			return new WP_Error(
				'fsc_rate_limited',
				__( 'تعداد درخواست‌ها بیش از حد مجاز است. لطفاً چند دقیقه بعد تلاش کنید.', 'wp-form-security-code' )
			);
		}

		$limiter->hit( 'comment_check' );

		$code  = $this->read_field( self::FIELD_CODE );
		$token = $this->read_field( self::FIELD_TOKEN );

		if ( '' === $code || '' === $token ) {
			return new WP_Error(
				'fsc_captcha_required',
				__( 'لطفاً کد امنیتی را وارد کنید.', 'wp-form-security-code' )
			);
		}

		$code = PersianDigits::to_ascii( $code );

		$service = new CaptchaService();
		if ( ! $service->verify( $token, $code ) ) {
			return new WP_Error(
				'fsc_captcha_invalid',
				__( 'کد امنیتی نادرست است.', 'wp-form-security-code' )
			);
		}

		return true;
	}

	/**
	 * Read and sanitize a POST field.
	 *
	 * @param string $key Field key.
	 */
	private function read_field( string $key ): string {
		if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return '';
		}

		return sanitize_text_field( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
}
