<?php
/**
 * Ajax comment captcha pre-check.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Ajax;

use FormSecurityCode\Services\CommentPass;
use FormSecurityCode\Services\Validator;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Class CommentHandler
 */
class CommentHandler {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'wp_ajax_fsc_comment_check', array( $this, 'check' ) );
		add_action( 'wp_ajax_nopriv_fsc_comment_check', array( $this, 'check' ) );
	}

	/**
	 * Validate captcha via Ajax before native comment POST.
	 */
	public function check(): void {
		check_ajax_referer( 'fsc_frontend', 'nonce' );

		$validator = new Validator();
		$result    = $validator->verify_request();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		$token = isset( $_POST[ Validator::FIELD_TOKEN ] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
			? sanitize_text_field( wp_unslash( $_POST[ Validator::FIELD_TOKEN ] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
			: '';

		wp_send_json_success(
			array(
				'pass' => CommentPass::issue( $token ),
			)
		);
	}
}
