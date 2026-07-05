<?php
/**
 * One-time pass token after Ajax captcha check (comment form).
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Services;

defined( 'ABSPATH' ) || exit;

/**
 * Class CommentPass
 */
class CommentPass {

	public const FIELD = 'fsc_comment_pass';

	private const TRANSIENT_PREFIX = 'fsc_comment_pass_';
	private const TTL              = 120;

	/**
	 * Issue pass token after successful Ajax captcha verification.
	 *
	 * @param string $captcha_token Captcha token to consume on final submit.
	 */
	public static function issue( string $captcha_token ): string {
		$captcha_token = sanitize_text_field( $captcha_token );
		$pass          = wp_generate_password( 32, false, false );

		set_transient(
			self::TRANSIENT_PREFIX . $pass,
			array(
				'client'        => self::client_hash(),
				'captcha_token' => $captcha_token,
			),
			self::TTL
		);

		return $pass;
	}

	/**
	 * Consume pass token (one-time) and linked captcha token.
	 *
	 * @param string $token Pass token.
	 */
	public static function consume( string $token ): bool {
		$token = sanitize_text_field( $token );

		if ( '' === $token || strlen( $token ) > 64 ) {
			return false;
		}

		$key    = self::TRANSIENT_PREFIX . $token;
		$stored = get_transient( $key );
		delete_transient( $key );

		if ( ! is_array( $stored ) ) {
			return false;
		}

		$client = isset( $stored['client'] ) ? (string) $stored['client'] : '';

		if ( ! hash_equals( $client, self::client_hash() ) ) {
			return false;
		}

		if ( ! empty( $stored['captcha_token'] ) ) {
			$captcha = new CaptchaService();
			$captcha->consume_token( (string) $stored['captcha_token'] );
		}

		return true;
	}

	/**
	 * Client identifier hash.
	 */
	private static function client_hash(): string {
		$ip = '';

		if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$parts = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
			$ip    = trim( $parts[0] );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$ua = isset( $_SERVER['HTTP_USER_AGENT'] )
			? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) )
			: '';

		return md5( $ip . '|' . $ua );
	}
}
